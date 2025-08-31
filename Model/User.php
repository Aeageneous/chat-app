<?php
namespace Model;

use JsonSerializable;

class User implements JsonSerializable {
    public $username;       // ✅ public yapıldı
    public $about;
    public $city;
    public $gender;
    public $history = [];

    public function __construct($username = null) {
        $this->username = $username;
    }

    // JSON'dan User nesnesi oluşturur
    public static function fromJson($data): User {
        $user = new User();
        $user->username = $data->username ?? null;
        $user->about = $data->about ?? '';
        $user->city = $data->city ?? '';
        $user->gender = $data->gender ?? '';
        $user->history = $data->history ?? [];
        return $user;
    }

    // User nesnesini JSON'a çevirir (saveUser için)
    public function toJson(): array {
        return [
            "username" => $this->username,
            "about"    => $this->about,
            "city"     => $this->city,
            "gender"   => $this->gender,
            "history"  => $this->history,
        ];
    }

    // JsonSerializable arayüzü için
    public function jsonSerialize(): mixed {
        return $this->toJson();
    }
}
