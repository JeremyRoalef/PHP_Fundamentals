<?php
	//Associative array
	$person = [
		'name' => "John",
		'age' => 21,
		'country' => "US"
	];
	
	//Indexed array
	$shopping_list = [
		'food',
		'water',
		'games'
	];
	
	//Nested array
	$members = [
		['name' => "John", 'age' => 21, 'country' => 'US'],
		['name' => "Joe", 'age' => 18, 'country' => 'Japan'],
		['name' => "Bob", 'age' => 44, 'country' => 'UK']
	];
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Array Testing</title>
	</head>
	
	<body>
		<p>
			<!--Associative array-->
			Person's name: <?= $person['name'] ?> <br>
			Person's age: <?= $person['age'] ?> <br>
			Person's Country: <?= $person['country']?> <br>
			------------------------------<br>
			
			<!--Indexed array-->
			Shopping List:<br>
			<?= $shopping_list[0]?><br>
			<?= $shopping_list[1]?><br>
			<?= $shopping_list[2]?><br>
			------------------------------<br>
			
			<!--Nested array-->
			Members:<br>
			------------------------------<br>
			Name: <?= $members[0]['name']?><br>
			Name: <?= $members[0]['age']?><br>
			Name: <?= $members[0]['country']?><br>
			------------------------------<br>
			Name: <?= $members[1]['name']?><br>
			Name: <?= $members[1]['age']?><br>
			Name: <?= $members[1]['country']?><br>
			------------------------------<br>
			Name: <?= $members[2]['name']?><br>
			Name: <?= $members[2]['age']?><br>
			Name: <?= $members[2]['country']?><br>
		</p>
	</body>
</html>