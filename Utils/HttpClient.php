<?php
namespace Utils;

class HttpClient {

    private static function prepareHeaders($token = null): array {
        $headers = ["Content-Type: application/json", "Accept: application/json"];
        if ($token) {
            $headers[] = "Authorization: Bearer $token";
        }
        return $headers;
    }

    public static function get($url, $token = null) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, self::prepareHeaders($token));

        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($status === 200 && !empty($result)) {
            return json_decode($result);
        } elseif ($status === 204) {
            return true;
        }
        throw new \Exception("HTTP $status: $result | cURL: $error");
    }

    public static function post($url, $data, $token = null) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, self::prepareHeaders($token));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status === 200 && !empty($result)) {
            return json_decode($result);
        } elseif ($status === 204) {
            return true;
        }
        throw new \Exception("HTTP $status: $result");
    }

    public static function put($url, $data, $token = null) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_HTTPHEADER, self::prepareHeaders($token));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status === 200 && !empty($result)) {
            return json_decode($result);
        } elseif ($status === 204) {
            return true;
        }
        throw new \Exception("HTTP $status: $result");
    }

    public static function delete($url, $token = null) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_HTTPHEADER, self::prepareHeaders($token));

        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status === 200 && !empty($result)) {
            return json_decode($result);
        } elseif ($status === 204) {
            return true;
        }
        throw new \Exception("HTTP $status: $result");
    }
}
