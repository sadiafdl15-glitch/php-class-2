<?php




$num = 11;
if ($num % 2  == 0){
    echo "$num is an even number";
}else {
    echo "$num is an odd number";
}


echo "<br>";


$num1 = -11;
if ($num1 > 0){
    echo "$num1 is a positive number";
}else if ($num <0) {
    echo "$num1 is a negative number";
}else {
echo " $num1 is zero";
}


echo "<br>";

$a = 10;
$b = 15;
$c = 100;

if ($a > $b && $a>$c){
    echo " a is the greatest number";
}else if ( $b > $a && $b>$c ){
   echo "b is the greatest number";
} else {

echo " c is the greatest number";
}


echo "<br>";

$otp = rand(1111, 9999);
$msg = "Your otp is $otp";
echo $msg;



echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";


 function sendSms ($type){
 
 if($type== 'otp'){
    $otp = uniqid();
    $msg = "Your otp is $otp";
 } else if ($type== 'forget_psk'){
     $otp = rand(1111, 9999);
    $msg = "Your forget password is $otp";
 } else if ($type== 'pickup'){
    $otp = rand (1111, 9999);
    $msg = "Your pickup is schedueled for tomorrow at 10 am";
 } else{
     $msg = "Invalid type";
 }
   
 
    echo $msg;

 }

   
 sendSms('otp');
 sendSms('forget_psk');
 sendSms('pickup');
 sendSms('fgytt');

 echo "<br>";
  echo "<br>";
   echo "<br>";

 ?>

<select name="" id="">
<?php

 for($i = 1876; $i<= 2026; $i++){
    echo "<option>  $i </option>" ;
 }

?>

</select>

<?php

$users = [
    [ 'name' => 'John Doe',
      'attendance' => false,
    ],
    [ 'name' => 'John Jill',
       'attendance' => true,
        ]
];
 echo $users[0]['name']. "== absent"; 
 ?>


 
 <ul>
     <?php
 foreach ($users as $user){
    if ( $user[ 'attendance']== true){
        echo "<li>".$user['name']."--Present </li>";
    }
    if ($user ['attendance']== false){
        echo "<li>".$user['name']. "-- Absent </li>" ;  
     }
 }
?>

</ul>

<?php

$products = [
    ['name' => 'Starlink Mini Kit' ,
    'discount_price' => 21200 ,  
    'price' => 26500 ,
    'image'=> 'https://www.startech.com.bd/image/cache/catalog/starlink/starlink-mini/starlink-mini-200x200.webp'
     ],

       ['name' => 'EcoFlow River 3 UPS & Portable Power Station' ,
    'discount_price' => 0 ,
    'price' => 50000 ,
    'image'=> 'https://www.startech.com.bd/image/cache/catalog/portable-power-station/ecoflow/river-3/river-3-aus-port-200x200.webp'
     ],

       ['name' => 'Xtrike Me GC-907 RGB Gaming Chair' ,
    'discount_price' => 20000 ,
    'price' => 40000 ,
    'image'=> 'https://www.startech.com.bd/image/cache/catalog/gaming-chair/xtrike-me/gc-907/gc-907-01-200x200.webp'
     ],

       ['name' => 'Haier 1.6 Ton CleanCool Inverter AC' ,
    'discount_price' => null ,
    'price' => 40000 ,
    'image'=> 'https://www.startech.com.bd/image/cache/catalog/air-conditioner/haier/hsu-19cleancool/hsu-19cleancool-official-05-200x200.webp'
     ],
]




?>


<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php class 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <?php

            foreach($products as $product){

            ?>
            <div class="col-lg-2">
                <div class="card">
                    <div class="card-thumbnail">
                        <img  class = "img-fluid" src= "<?php echo $product['image']?>" alt="">
                    </div>
                    <div class="card-body">
                        <a href="">"<?php echo $product['name']?>"</a>
                        <p>
<?php
if ($product['discount_price']) {
    echo number_format($product['discount_price']) . "৳ <del>" . number_format($product['price']) . "৳</del>";
} else {
    echo number_format($product['price']) . "৳";
}
?>
</p>
                    </div>
                </div>
            </div>

            <?php

            }
            ?>
            
        </div>

    </div>
    
</body>
</html>
