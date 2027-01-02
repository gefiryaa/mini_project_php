<?php
declare(strict_types=1);

/**
 * Class User menyimpan data pengguna yang sedang login.
 * Property dibuat private agar hanya bisa diakses lewat method.
 */
class User
{
    private int $iduser = 0;
    private string $nama = "";
    private string $email = "";

    /**
     * Isi data user dari array; jika kosong, ambil dari $_SESSION.
     */
    public function set_user(array $data = []): void
    {
        if ($data === []) {
            $data = [
                "iduser" => $_SESSION["user_id"] ?? 0,
                "nama" => $_SESSION["nama"] ?? "",
                "email" => $_SESSION["email"] ?? "",
            ];
        }

        $this->iduser = (int) ($data["iduser"] ?? 0);
        $this->nama = (string) ($data["nama"] ?? "");
        $this->email = (string) ($data["email"] ?? "");
    }

    public function get_nama(): string
    {
        return $this->nama;
    }

    /**
     * @return array{iduser: int, nama: string, email: string}
     */
    public function get_user(): array
    {
        return [
            "iduser" => $this->iduser,
            "nama" => $this->nama,
            "email" => $this->email,
        ];
    }
}
