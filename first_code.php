<?php
function processOrder($user, $item, $qty, $price)
{
    if ($qty <= 0) {
        return "Error"; 
        // RAWAN BUG:
        // Saat gagal mengembalikan string,
        // sedangkan saat berhasil mengembalikan array.
    }

    $total = $qty * $price;
    // RAWAN BUG:
    // Harga tidak divalidasi, sehingga bisa bernilai negatif.

    $order = [
        'user' => $user,
        'item' => $item,
        'total' => $total,
        'status' => 'pending',
    ];

    return $order;
}

$res = processOrder("Budi", "Laptop", 2, 10000000);

$res['status'] = 'COMPLETED_WITHOUT_PAYMENT';
// RAWAN BUG:
// Status dapat diubah langsung dari luar,
// walaupun pesanan belum dibayar.

