<?php
	declare(strict_types = 1); //Enforce strict data types in php

	$my_global_var = 10;

	function my_void_function(){ //Basic function declaration
		
	}
	function return_value(){ //value-reurning function
		return 7;
	}
	function get_sum($num1, $num2){ //Parameter passing
		return $num1 + $num2;
	}
	function get_total($price, $tax = 0.2){ //Optional/default-value parameter
		return $price * (1+$tax);
	}
	function return_many_values(){ //php does not inherintly support returning multiple values, but you can return arrays that store many values
		$nums = [1,2,3,4,5,6,7,8,9];
		return $nums;
	}
	function accessing_global_variable(){
		global $my_global_var; //Getting the global variable reference
		return $my_global_var;
	}
	function static_function_variable(){
		static $num_of_calls = 0; //static variable initialization
		$num_of_calls++;
		return $num_of_calls;
	}
	function type_enforcement(int $forced_int, string $forced_string): int{ //Enforcing parameter and return type
		echo "\n$forced_string\n";
		return $forced_int;
	}
?>

<!DOCTYPE html>
<html>
	<body>
		<?php
			$message = get_sum(num2: 7, num1: 2); //Naming arguments for functions
			//$my_int = type_enforcement("6", 7); <- Throws an error becuase function expects "6" to be an int, not a string
			echo "$message\n";
			echo static_function_variable();
			echo static_function_variable();
			echo static_function_variable(); //Notice the printed value & how that relates to the static variable in memory
		?>
	</body>
</html>