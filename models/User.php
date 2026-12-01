<?php
/** Kelas User: mencakup Volunteer dan Admin lewat atribut role. */
class User {
    public static function cekEmail(string $email): bool {               // UC-01
        return (int)val('SELECT COUNT(*) FROM users WHERE email = ?', [strtolower(trim($email))]) > 0;
    }
    public static function simpanAkun(array $d): int {                    // UC-01 (role selalu volunteer)
        q('INSERT INTO users (name,email,password,phone,role,created_at) VALUES (?,?,?,?,?,?)', [
            trim($d['name']), strtolower(trim($d['email'])), password_hash($d['password'], PASSWORD_DEFAULT),
            trim($d['phone']), 'volunteer', now()]);
        return (int)db()->lastInsertId();
    }
    public static function cariAkun(string $email): ?array {              // UC-02
        return one('SELECT * FROM users WHERE email = ?', [strtolower(trim($email))]);
    }
    public static function cocokkanPassword(int $user_id, string $password): bool { // UC-02
        $h = val('SELECT password FROM users WHERE user_id = ?', [$user_id]);
        return $h !== null && password_verify($password, $h);
    }
    public static function buatSesi(int $user_id, string $role): void {   // UC-02
        session_regenerate_id(true);
        $u = one('SELECT user_id,name,email,role FROM users WHERE user_id = ?', [$user_id]);
        $_SESSION['user'] = ['user_id' => (int)$u['user_id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $role];
    }
    public static function hitungVolunteer(): int {                       // UC-09
        return (int)val("SELECT COUNT(*) FROM users WHERE role = 'volunteer'");
    }
}
