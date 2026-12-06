<?php

namespace FaithGuard\Auth;

use DateTimeImmutable;
use DateTimeZone;
use FaithGuard\Repository\LoginAttemptRepository;
use FaithGuard\Repository\SessionRepository;
use FaithGuard\Repository\UserRepository;
use InvalidArgumentException;
use PDOException;
use Throwable;

final class AuthController
{
    private const DUMMY_PASSWORD_HASH = '$2y$10$wOR.y5UzBL3qKXKCivVfPO2Q7y9DbjK.YCRsgeTbWjbz56cr3sInK';

    private $users;
    private $sessions;
    private $loginAttempts;
    private $attemptKey;
    private $trustedProxies;

    public function __construct(
        UserRepository $users,
        SessionRepository $sessions,
        LoginAttemptRepository $loginAttempts,
        string $dataKey,
        array $trustedProxies = []
    ) {
        $decodedKey = base64_decode($dataKey, true);
        if ($decodedKey === false || strlen($decodedKey) !== 32) {
            throw new InvalidArgumentException('The configured security key must decode to 32 bytes.');
        }

        $packedTrustedProxies = [];
        foreach ($trustedProxies as $trustedProxy) {
            if (!is_string($trustedProxy) || filter_var($trustedProxy, FILTER_VALIDATE_IP) === false) {
                throw new InvalidArgumentException('Trusted proxies must be valid IP addresses.');
            }
            $packedTrustedProxies[] = inet_pton($trustedProxy);
        }

        $this->users = $users;
        $this->sessions = $sessions;
        $this->loginAttempts = $loginAttempts;
        $this->attemptKey = $decodedKey;
        $this->trustedProxies = $packedTrustedProxies;
    }

    public static function registrationForm(): string
    {
        $options = '';
        foreach (UserRepository::booksByTestament() as $testament => $books) {
            $options .= '<optgroup label="' . htmlspecialchars($testament, ENT_QUOTES, 'UTF-8') . '">';
            foreach ($books as $book) {
                $escapedBook = htmlspecialchars($book, ENT_QUOTES, 'UTF-8');
                $options .= '<option value="' . $escapedBook . '">' . $escapedBook . '</option>';
            }
            $options .= '</optgroup>';
        }

        return '<form method="post" action="/auth?route=register" accept-charset="UTF-8" data-auth-form="register">'
            . Csrf::field()
            . '<label for="register-email">Email</label>'
            . '<input id="register-email" name="email" type="email" maxlength="254" required autocomplete="email">'
            . '<label for="register-password">Password</label>'
            . '<input id="register-password" name="password" type="password" minlength="8" '
            . 'pattern="(?=.*[0-9]).{8,}" required autocomplete="new-password">'
            . '<label for="register-preferred-book">Preferred Biblical Book</label>'
            . '<select id="register-preferred-book" name="preferred_book" required>'
            . '<option value="" selected disabled>Select a book</option>' . $options . '</select>'
            . '<label><input name="terms" type="checkbox" value="1" required> I accept the terms.</label>'
            . '<div class="c-alert" data-auth-status role="status" hidden></div>'
            . '<button class="c-button c-button--primary" type="submit">Create account</button></form>';
    }

    public function register(array $input): array
    {
        if (!Csrf::verify(isset($input['csrf_token']) ? $input['csrf_token'] : null)) {
            return $this->result(403, 'The request could not be verified.');
        }

        $registrationIdentifier = $this->registrationAttemptIdentifier();
        $registrationWindow = new DateTimeImmutable('-1 hour', new DateTimeZone('UTC'));
        if ($this->loginAttempts->countRecentFailures($registrationIdentifier, $registrationWindow) >= 5) {
            return $this->result(429, 'Too many registration attempts. Please try again later.');
        }
        $this->loginAttempts->recordFailure($registrationIdentifier);

        $email = isset($input['email']) && is_string($input['email'])
            ? strtolower(trim($input['email']))
            : '';
        $password = isset($input['password']) && is_string($input['password']) ? $input['password'] : '';
        $preferredBook = isset($input['preferred_book']) && is_string($input['preferred_book'])
            ? $input['preferred_book']
            : '';
        $acceptedTerms = isset($input['terms']) && in_array($input['terms'], ['1', 'on'], true);

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 254) {
            return $this->result(422, 'Enter a valid email address.');
        }
        if (strlen($password) < 8 || preg_match('/[0-9]/', $password) !== 1) {
            return $this->result(422, 'Use a password of at least 8 characters, including a number.');
        }
        if (!UserRepository::isPreferredBookAllowed($preferredBook)) {
            return $this->result(422, 'Choose a valid preferred Biblical Book.');
        }
        if (!$acceptedTerms) {
            return $this->result(422, 'You must accept the terms to register.');
        }

        $registrationMessage = 'If registration is available for this address, the request has been accepted.';
        try {
            $this->users->create($email, password_hash($password, PASSWORD_DEFAULT), $preferredBook);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                return $this->result(201, $registrationMessage);
            }

            return $this->result(500, 'Registration is temporarily unavailable.');
        } catch (Throwable $exception) {
            return $this->result(500, 'Registration is temporarily unavailable.');
        }

        return $this->result(201, $registrationMessage);
    }

    public function login(array $input): array
    {
        if (!Csrf::verify(isset($input['csrf_token']) ? $input['csrf_token'] : null)) {
            return $this->result(403, 'The request could not be verified.');
        }

        $email = isset($input['email']) && is_string($input['email'])
            ? strtolower(trim($input['email']))
            : '';
        $password = isset($input['password']) && is_string($input['password']) ? $input['password'] : '';
        $identifierHash = $this->loginAttemptIdentifier($email);
        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $recentFailures = $this->loginAttempts->countRecentFailures(
            $identifierHash,
            $now->modify('-15 minutes')
        );
        if ($recentFailures >= 5) {
            return $this->result(429, 'Too many sign-in attempts. Please try again later.');
        }

        $user = $this->users->findByEmail($email);

        $passwordHash = $user === null ? self::DUMMY_PASSWORD_HASH : $user['password_hash'];
        $passwordMatches = password_verify($password, $passwordHash);
        if ($user === null || !$passwordMatches) {
            $this->recordLoginFailure($identifierHash, $recentFailures);
            return $this->result(401, 'Email or password is incorrect.');
        }
        if (!$user['is_active']) {
            $this->recordLoginFailure($identifierHash, $recentFailures);
            return $this->result(401, 'Email or password is incorrect.');
        }

        $oldSessionId = session_id();
        if (!session_regenerate_id(true)) {
            return $this->result(500, 'Sign-in is temporarily unavailable.');
        }

        try {
            $expiresAt = new DateTimeImmutable('+12 hours');
            if ($oldSessionId !== '') {
                $this->sessions->invalidate($oldSessionId);
            }
            $this->sessions->store(session_id(), $user['id'], $expiresAt);
            $this->loginAttempts->clearFailures($identifierHash);
        } catch (Throwable $exception) {
            $_SESSION = [];
            session_destroy();
            Csrf::expireCookie();

            return $this->result(500, 'Sign-in is temporarily unavailable.');
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return [
            'status' => 200,
            'message' => 'Signed in.',
            'csrf_token' => $_SESSION['csrf_token'],
        ];
    }

    public function logout(array $input): array
    {
        if (!Csrf::verify(isset($input['csrf_token']) ? $input['csrf_token'] : null)) {
            return $this->result(403, 'The request could not be verified.');
        }

        try {
            $this->sessions->invalidate(session_id());
        } catch (Throwable $exception) {
            return $this->result(500, 'Sign-out could not be completed; your session remains active. Please try again.');
        }

        $_SESSION = [];
        session_destroy();
        Csrf::expireCookie();

        return $this->result(200, 'Signed out.');
    }

    private function result(int $status, string $message): array
    {
        return ['status' => $status, 'message' => $message];
    }

    private function loginAttemptIdentifier(string $email): string
    {
        $address = $this->clientAddress();
        $message = "faithguard-login-attempt\0"
            . pack('N', strlen($email)) . $email
            . pack('N', strlen($address)) . $address;

        return hash_hmac('sha256', $message, $this->attemptKey);
    }

    private function registrationAttemptIdentifier(): string
    {
        return hash_hmac(
            'sha256',
            "faithguard-registration-attempt\0" . $this->clientAddress(),
            $this->attemptKey
        );
    }

    private function clientAddress(): string
    {
        $remoteAddress = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR'])
            ? $_SERVER['REMOTE_ADDR']
            : '';
        $remotePacked = $remoteAddress === '' ? false : @inet_pton($remoteAddress);
        if ($remotePacked === false || !in_array($remotePacked, $this->trustedProxies, true)) {
            return $remotePacked === false ? '' : $remotePacked;
        }

        $forwardedFor = isset($_SERVER['HTTP_X_FORWARDED_FOR']) && is_string($_SERVER['HTTP_X_FORWARDED_FOR'])
            ? trim($_SERVER['HTTP_X_FORWARDED_FOR'])
            : '';
        if ($forwardedFor === '' || strlen($forwardedFor) > 512) {
            return $remotePacked;
        }

        $forwardedHops = array_map('trim', explode(',', $forwardedFor));
        if (count($forwardedHops) > 10) {
            return $remotePacked;
        }

        $packedHops = [];
        foreach ($forwardedHops as $forwardedHop) {
            $nextAddress = @inet_pton($forwardedHop);
            if ($nextAddress === false) {
                return $remotePacked;
            }
            $packedHops[] = $nextAddress;
        }

        $clientPacked = $remotePacked;
        foreach (array_reverse($packedHops) as $nextAddress) {
            if (!in_array($clientPacked, $this->trustedProxies, true)) {
                break;
            }
            $clientPacked = $nextAddress;
        }

        return in_array($clientPacked, $this->trustedProxies, true)
            ? $remotePacked
            : $clientPacked;
    }

    private function recordLoginFailure(string $identifierHash, int $recentFailures): void
    {
        $this->loginAttempts->recordFailure($identifierHash);
        sleep(min(4, 1 << min($recentFailures, 2)));
    }
}
