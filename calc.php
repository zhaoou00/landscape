<!DOCTYPE html>
<html>
<head>
    <title>CSV Data Entry and Summary</title>
</head>
<body>
<?php
 if ($_SERVER["REQUEST_METHOD"] === "POST") {
     // Process the submitted data
      $data = $_POST['data'];
      $sums = [];

      // Handle cases where "who" is blank by using "comment"
      $indices = array_keys($data['address']);
      // Loop through the keys to access the data for each row
      echo '<h2>Entire Table</h2>';
      echo '<table border="1">';
      echo '<tr><th>Address</th><th>Who</th><th>Comment</th><th>Price</th></tr>';
      foreach ($indices as $index) {
           $address = $data['address'][$index];
           $who = $data['who'][$index];
           $comment = $data['comment'][$index];
           $price = $data['price'][$index];

            if (empty($who)) {
                $who = $comment;
	    }

          echo "<tr>";
          echo "<td>{$address}</td>";
          echo "<td>{$who}</td>";
          echo "<td>{$comment}</td>";
          echo "<td>{$price}</td>";
          echo "</tr>";

           // Ensure "price" is a float
           $price= (float) $price;

           // Sum "price" by "who"
           if (!isset($sums[$who])) {
               $sums[$who] = 0;
           }
           $sums[$who] += $price;
	   //var_dump($price);
      }
      
      echo '</table>';

      //var_dump($array_sum($sums));
      // Output the summary table
      echo '<h2>Summary Table</h2>';
      echo '<table border="1">';
      echo '<tr><th>Who</th><th>Total Price</th></tr>';
      foreach ($sums as $who => $totalPrice) {
          echo "<tr><td>$who</td><td>$totalPrice</td></tr>";
      }
      $total = 0;
      foreach ($sums as $who => $price) {
	$total += $price;
      }

      echo "<tr><td>Total</td><td>$total</td></tr>";
      echo '</table>';
 } else {
    // Read data from "data.csv"
     $csvData = [];

     if (($handle = fopen('data.csv', 'r')) !== false) {
         // Read the first row as column names
         $columnNames = fgetcsv($handle, 1000, ',');

         while ($row = fgetcsv($handle, 1000, ',')) {
             // Create an associative array with column names as keys
             $rowData = array_combine($columnNames, $row);

             $csvData[] = [
                 'who' => $rowData['who'],
                 'address' => $rowData['address'],
                 'price' => '',
                 'comment' => '',
             ];
         }
         fclose($handle);
     }

  // Display the form
    echo '<h2>CSV Data Entry</h2>';
     echo '<form method="post" action="calc.php">';
     echo '<table border="1">';
     echo '<tr>';
     // Dynamically create input fields based on the CSV data
     foreach ($csvData[0] as $column => $value) {
         echo "<th>$column</th>";
     }

     if (!empty($csvData)) {
         foreach ($csvData as $row) {
             echo '<tr>';
             echo "<td><input size=1 name='data[who][]' value='{$row['who']}' readonly></td>";
             echo "<td><input type='text' size=17 name='data[address][]' value='{$row['address']}' readonly></td>";
             echo "<td><input type='number' style=\"width: 3em\" name='data[price][]' value='' step='1'></td>";
             echo "<td><input type='text'size=10  name='data[comment][]' value=''></td>";
             echo '</tr>';
         }
     }
     echo '</table>';
     echo '<input type="submit" name="submit" value="Submit">';
     echo '</form>';
}
?>
</body>
</html>
