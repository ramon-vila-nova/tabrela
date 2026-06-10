<?php

$pessoas = [
    [
       'id' => '1',
       'nome' => 'mono',
       'idade' => '18',
       'trabalho' => 'youtuber',
       'salario' => '10'

    ],
    [
        'id' => '2',
        'nome' => 'toriel',
        'idade' => '35',
        'trabalho' => 'cuidadora das ruinas',
        'salario' => '20'
 
    ],
    [
        'id' => '3',
        'nome' => 'link',
        'idade' => '18',
        'trabalho' => 'ser confudido com a zelda',
        'salario' => '30'
 
    ],
    [
        'id' => '4',
        'nome' => 'boto cor de rosa',
        'idade' => '45',
        'trabalho' => 'pegar mulher casada',
        'salario' => '40'
 
    ], 
    [
        'id' => '5',
        'nome' => 'kleber',
        'idade' => '67',
        'trabalho' => 'carpinteiro',
        'salario' => '50'
 
    ], 
    [
        'id' => '6',
        'nome' => 'kirby',
        'idade' => '9900',
        'trabalho' => 'destruir o universo por um bolo',
        'salario' => 'comida'
 
    ],
    [
        'id' => '7',
        'nome' => 'kratos',
        'idade' => '9000',
        'trabalho' => 'matar o olimpo',
        'salario' => '70'
 
    ],
    [
        'id' => '8',
        'nome' => 'peixe lua',
        'idade' => '76',
        'trabalho' => 'ser inutil',
        'salario' => '80'
 
    ],
    [
        'id' => '9',
        'nome' => 'mettaton',
        'idade' => '24',
        'trabalho' => 'astrode tv',
        'salario' => '90'
 
    ],
    [
        'id' => '10',
        'nome' => 'antetegmon',
        'idade' => '18',
        'trabalho' => 'gamer',
        'salario' => '444444'
 
    ]
    
]

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table>
        <tr>
            <th>id</th>
            <th>nome</th>
            <th>idade</th>
            <th>trabalho</th>
            <th>salario</th>
        </tr>
        <?php foreach($pessoas as $pessoa):?> 
        <tr>
            <td><?php echo $pessoa['id'] ?></td>
            <td><?php echo $pessoa['nome'] ?></td>
            <td><?php echo $pessoa['idade'] ?></td>
            <td><?php echo $pessoa['trabalho'] ?></td>
            <td><?php echo $pessoa['salario'] ?></td>
        </tr>
        <?php endforeach?>
    </table>
</body>
</html>