<?php 
require("function.php");

if(!isset($_GET['id'])){
    echo "
        <script>
            alert('ID tidak ditemukan!');
            document.location.href = 'index.php';
        </script>
    ";
    exit;
}

$id = $_GET['id'];

if(hapus_data($id) > 0){
    echo "
        <script>
            alert('Data berhasil dihapus dari database!');
            document.location.href = 'index.php';
        </script>
    ";
}else{
    echo "
        <script>
            alert('Data gagal dihapus dari database!');
            document.location.href = 'index.php';
        </script>
    ";
}
?>
