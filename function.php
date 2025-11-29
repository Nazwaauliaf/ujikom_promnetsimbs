<?php
$conn = mysqli_connect("localhost", "root", "", "simbs");

function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

// fungsi tambah data
function tambah_data($data){
    global $conn;

    $nama_buku     = $data['nama_buku'];
    $deskripsi     = $data['deskripsi'];
    $id_kategori   = $data['kategori'];
    $tahun_terbit  = $data['tahun_terbit'];
    $tanggal_input = $data['tanggal_input'];
    $penulis       = $data['penulis'];
    $harga         = $data['harga'];
    $cover_buku    = $data['cover_buku'];

    $query = "INSERT INTO data_buku 
                (nama_buku, deskripsi, id_kategori, tahun_terbit, tanggal_input, penulis, harga, cover_buku)
              VALUES 
                ('$nama_buku', '$deskripsi', '$id_kategori', '$tahun_terbit', '$tanggal_input', '$penulis','$harga', '$cover_buku')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}



// fungsi hapus data
function hapus_data($id_buku){
    global $conn;
    $query = "DELETE FROM data_buku WHERE id_buku = $id_buku";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi ubah data
function ubah_data($data){
    global $conn;

    if(!isset($data['id_buku']) || empty($data['id_buku'])){
        return false;
    }

    $id_buku       = $data['id_buku'];
    $nama_buku     = $data['nama_buku'];
    $deskripsi     = $data['deskripsi'];
    $id_kategori   = $data['kategori'];
    $tahun_terbit  = $data['tahun_terbit'];
    $tanggal_input = $data['tanggal_input'];
    $penulis       = $data['penulis'];
    $harga         = $data['harga'];
    $cover_buku    = $data['cover_buku'];

    $query = "UPDATE data_buku SET
                nama_buku = '$nama_buku',
                deskripsi = '$deskripsi',
                id_kategori = '$id_kategori',
                tahun_terbit = '$tahun_terbit',
                tanggal_input = '$tanggal_input',
                penulis = '$penulis',
                harga = '$harga',
                cover_buku = '$cover_buku'
              WHERE id_buku = $id_buku";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi search
function search_data($keyword){
    global $conn;

    $keyword = mysqli_real_escape_string($conn, $keyword);

    $query = "SELECT b.*, k.nama_kategori
              FROM data_buku b
              JOIN data_kategori k ON b.id_kategori = k.id_kategori
              WHERE b.nama_buku LIKE '%$keyword%'
              OR b.penulis LIKE '%$keyword%'
              OR k.nama_kategori LIKE '%$keyword%'
              ORDER BY b.tanggal_input DESC";

    return query($query);
}

// fungsi register
function register($data){
    global $conn;

    $username = strtolower($data['username']);
    $email = $data['email'];
    $password = mysqli_real_escape_string($conn, $data['password']);

    $check = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    if(mysqli_fetch_assoc($check)){
        return "Username sudah terdaftar!";
    }

    if(strlen($password)<8){
        return"password harus mengandung minimal 8 karakter!";
    }
    
    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user (username, email, password) VALUES('$username', '$email', '$password')");

    return true;
}

// fungsi login
function login($data){
    global $conn;

    $username = $data['username'];
    $password = $data['password'];

    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            return true;
        }else{
            return "Password salah!";
        }
    } else {
        return "Username tidak terdaftar!";
    }
}
?>
