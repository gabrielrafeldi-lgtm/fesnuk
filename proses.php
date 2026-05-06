<?php
function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "fesnuk"
    );
    return $koneksi;
}
function register($username, $password){
    $query = "INSERT INTO user VALUES(NULL,'$username','$password','pengguna')";
    mysqli_query(db(),$query);
    echo '
    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <img src="..." class="rounded me-2" alt="...">
            <strong class="me-auto">Bootstrap</strong>
            <small>11 mins ago</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Hello, world! This is a toast message.
        </div>
        </div>
    ';
    ?>
    <script>
        location.href = "login.php";
    </script>
        
    <?php
}
function cek_data($data){
    if(isset($_POST[$data]) == true){
        if($_POST[$data] == NULL){
            return 0;
        }else{
            return $_POST[$data];
        }
    }else{
        return 0;
    }
}


$dor = cek_data("dor");
if($dor == "register"){
    register(cek_data("username"),cek_data("password"));
}else if($dor == "login"){
    cek_table(cek_data("user"), cek_data("pass"));
}

?>