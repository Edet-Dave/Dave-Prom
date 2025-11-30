<?php

$random_numbers = [];
for ($i = 0; $i < 10; $i++){$random_numbers[] = rand(1, 100);}
echo "Original Array:\n"; 
print_r($random_numbers);
$doubled_numbers = [];
foreach ($random_numbers as $num){
    $doubled_numbers[] = $num * 2;
    echo "\nDoubled Array:\n";
    print_r($doubled_numbers);
}

 
// echo "please enter your age:";
// $age =  trim(fgets(STDIN));
// if (!is_numeric($age)  || $age< 0){
//     echo "Invalid age. please enter a valid age.";
// }else{
//     if ($age < 13){
//         echo "You are a child";
//     }elseif ($age >= 13 && $age < 20) {
//         echo "You are a teenager ";
//     }else{
//         echo "you are an adult.";
//     }
    
//     }
    

?>