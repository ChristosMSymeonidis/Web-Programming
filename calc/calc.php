<?php

$message = 'Please fill the values, choose operation and press the button "="' ;
$problem_message = '';
$result_message = '';

if( isset($_POST['submit']) ){
    // user pressed the = button 

    if(!isset($_POST['value_A']) || $_POST['value_A'] == '' ){
        // user did not fill the input for value a
        $problem_message = $problem_message . 'You need to fill the input for value A' . '<br/>' ;
        

    }
    if(!isset($_POST['value_B']) || $_POST['value_B'] == ''){
        // user did not fill the input for value 
        $problem_message = $problem_message . 'You need to fill the input for value B' . '<br/>';

    }

    if(isset($_POST['value_A']) && isset($_POST['value_B']) && $_POST['value_A'] != '' && $_POST['value_B'] != '')
    {
        switch ($_POST['operation']){
            case '+':
            $result = floatval($_POST['value_A']) + floatval($_POST['value_B']);
            $result_message = $_POST['value_A'] .' ' . $_POST['operation'] .' '. $_POST['value_B'] . ' = ' . $result;
            $problem_message = 'Everything worked fine!';
            break;
            case '-':
            $result = floatval($_POST['value_A']) - floatval($_POST['value_B']);
            $result_message = $_POST['value_A'] .' ' . $_POST['operation'] .' '. $_POST['value_B'] . ' = ' . $result;
            $problem_message = 'Everything worked fine!';

            break;
            case '*':
            $result = floatval($_POST['value_A']) * floatval($_POST['value_B']);
            $result_message = $_POST['value_A'] .' ' . $_POST['operation'] .' '. $_POST['value_B'] . ' = ' . $result;
            $problem_message = 'Everything worked fine!';

            break;
            case '/':
                if(floatval($_POST['value_B']) == 0){
                    $problem_message = 'Value B must not be equal to 0 when the operation is ' .$_POST['operation'] ;
                    break;

                }
            $result = floatval($_POST['value_A']) / floatval($_POST['value_B']);
            $result_message = $_POST['value_A'] .' ' . $_POST['operation'] .' '. $_POST['value_B'] . ' = ' . $result;
            $problem_message = 'Everything worked fine!';

            break;

        }
    }

}

?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    </head>
    <body> 
        <h1>Welcome</h1>
        <h1><?php echo $message ?> </h1>
    <form method="post" action="http://localhost/Lab05/calc.php">
        <label for="value_A">A: </label>
        <input id="value_A" name="value_A" type="number"/>
        <select name="operation" id="operation">
            <option value="+"> + </option>
            <option value="-"> - </option>
            <option value="*"> * </option>
            <option value="/"> / </option>
        </select>
        <label for="value_B">B: </label>
        <input id="value_B" name="value_B" type="number"/>
        <button name="submit" type="submit" > = </button>
    </form>
    <h1><?php echo $result_message ?> </h1>
    <h1><?php echo $problem_message ?> </h1>

</body>

</html>


