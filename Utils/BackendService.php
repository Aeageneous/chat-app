<?php
namespace Utils;

use Model\Friend;
use Model\User;
use Utils\HttpClient;

function join_paths() {
    $paths = array();
    foreach (func_get_args() as $arg) {
        if ($arg !== '') { $paths[] = $arg; }
    }
    return preg_replace('#/+#','/',join('/', $paths));
}

class BackendService {
    private $base;
    private $collection;

    public function __construct($base, $collection) {
        $this->base = $base;
        $this->collection = $collection;
    }

    private function endpoint($path) {
        return join_paths($this->base, $this->collection, $path);
    }

    // Login
    public function login($username, $password) {
        try {
            $url = $this->endpoint("login");
            $result = HttpClient::post($url, [
                "username" => $username,
                "password" => $password
            ]);
            $_SESSION["chat_token"] = $result->token;
            return true;
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    // Register (username only)
    public function register($username) {
        try {
            $url = $this->endpoint("user");
            $data = ["username" => $username];
            HttpClient::post($url, $data, ADMIN_TOKEN);
            return true;
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function loadUser($username): ?User {
        try {
            $url = $this->endpoint("user/" . urlencode($username));
            $data = HttpClient::get($url, $_SESSION["chat_token"] ?? ADMIN_TOKEN);
            return User::fromJson($data);
        } catch (\Exception $e) {
            error_log($e);
        }
        return null;
    }

    public function saveUser(User $user): bool {
        try {
            $url = $this->endpoint("user/" . urlencode($user->username));
            $data = $user->toJson();
            HttpClient::post($url, $data, $_SESSION["chat_token"] ?? ADMIN_TOKEN);
            return true;
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function userExists($username): bool {
        try {
            $url = $this->endpoint("user/" . urlencode($username));
            $response = HttpClient::get($url, ADMIN_TOKEN);
            return !empty((array) $response);
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            if (strpos($msg, '404') !== false || strpos($msg, 'not found') !== false) {
                return false;
            }
            return true;
        }
    }

    public function loadMessages($chatpartner) {
        try {
            $url = $this->endpoint("message/" . urlencode($chatpartner));
            return HttpClient::get($url, $_SESSION["chat_token"]);
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function loadFriends() {
        try {
            $url = $this->endpoint("friend");
            $data = HttpClient::get($url, $_SESSION["chat_token"]);
            $friends = [];
            foreach ($data as $element) {
                $friends[] = Friend::fromJson($element);
            }
            return $friends;
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function loadUsers() {
        try {
            $url = $this->endpoint("user");
            return HttpClient::get($url, $_SESSION["chat_token"]);
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function sendMessage($message) {
        try {
            $url = $this->endpoint("message");
            HttpClient::post($url, [
                "message" => $message->msg ?? $message->message ?? null,
                "to" => $message->to
            ], $_SESSION["chat_token"]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function friendRequest($friend) {
        try {
            $url = $this->endpoint("friend");
            HttpClient::post($url, $friend, $_SESSION["chat_token"]);
            return true;
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function friendAccept($friend) {
        try {
            $url = $this->endpoint("friend/" . urlencode($friend));
            HttpClient::put($url, ["status" => "accepted"], $_SESSION["chat_token"]);
            return true;
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function friendDismiss($friend) {
        try {
            $url = $this->endpoint("friend/" . urlencode($friend));
            HttpClient::put($url, ["status" => "dismissed"], $_SESSION["chat_token"]);
            return true;
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function removeFriend($friend) {
        try {
            $url = $this->endpoint("friend/" . urlencode($friend));
            HttpClient::delete($url, $_SESSION["chat_token"]);
            return true;
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }

    public function getUnread() {
        try {
            $url = $this->endpoint("unread");
            return HttpClient::get($url, $_SESSION["chat_token"]);
        } catch (\Exception $e) {
            error_log($e);
        }
        return false;
    }
}