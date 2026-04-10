<?php
function readCustomers($filename) {
    $customers = array();
    if (!file_exists($filename)) return $customers;
    
    $handle = fopen($filename, 'r');
    if (!$handle) return $customers;
    
    while (($line = fgets($handle)) !== false) {
        $line = trim($line);
        if (empty($line)) continue;
        
        $data = explode(';', $line);
        if (count($data) >= 12) {
            $customers[] = array(
                'customer_id' => $data[0],
                'first_name'  => $data[1],
                'last_name'   => $data[2],
                'email'       => $data[3],
                'university'  => $data[4],
                'address'     => $data[5],
                'city'        => $data[6],
                'state'       => $data[7],
                'country'     => $data[8],
                'zip'         => $data[9],
                'phone'       => $data[10],
                'sales'       => $data[11]
            );
        }
    }
    fclose($handle);
    return $customers;
}

function readOrders($customer_id, $filename) {
    $orders = array();
    if (!file_exists($filename)) return $orders;
    
    $handle = fopen($filename, 'r');
    if (!$handle) return $orders;
    
    while (($line = fgets($handle)) !== false) {
        $line = trim($line);
        if (empty($line)) continue;
        
        $data = explode(';', $line);
        if (count($data) >= 5 && $data[1] === $customer_id) {
            $orders[] = array(
                'order_id'      => $data[0],
                'customer_id'   => $data[1],
                'book_isbn'     => $data[2],
                'book_title'    => $data[3],
                'book_category' => $data[4]
            );
        }
    }
    fclose($handle);
    return $orders;
}
?>