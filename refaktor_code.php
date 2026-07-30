<?php
declare(strict_types=1); 
// Mengaktifkan strict type → agar lebih ketat tipe data harus sesuai (anti bug)

/*
========================
LAYER 1 — DOMAIN
========================
*/

// ENUM → membatasi status hanya 3 pilihan (tidak bisa string bebas)
enum Status: string {
    case PENDING = 'pending';
    case PAID = 'paid';
    case DONE = 'done';
}

// Value Object untuk uang
final class Money {

    // readonly → nilai tidak bisa diubah setelah dibuat
    public function __construct(public readonly int $amount) {

        // validasi → tidak boleh negatif
        if ($amount < 0) {
            throw new Exception("Harga tidak valid");
        }
    }

    // function untuk hitung total harga (price * qty)
    public function total(int $qty): self {
        return new self($this->amount * $qty);
    }
}

// Entity utama (Order)
final readonly class Order {  # untuk mencegah manipulasi liar kaya code yang dulu dan terkunci

    public function __construct(
        public string $user,   // nama user
        public int $qty,       // jumlah barang
        public Money $total,   // total harga (pakai object Money)
        public Status $status  // status order (enum)
    ) {

        // validasi qty → tidak boleh 0 atau negatif
        if ($qty <= 0) {
            throw new Exception("Qty harus > 0");
        }
    }

    // method untuk bayar
    public function pay(): self {

        // hanya boleh bayar kalau status masih pending
        if ($this->status !== Status::PENDING) {
            throw new Exception("Tidak bisa bayar");
        }

        // return object baru (immutable)
        return new self(
            $this->user,
            $this->qty,
            $this->total,
            Status::PAID
        );
    }

    // method untuk selesai
    public function done(): self {

        // harus sudah PAID dulu
        if ($this->status !== Status::PAID) {
            throw new Exception("Harus bayar dulu");
        }

        // return object baru dengan status DONE
        return new self(
            $this->user,
            $this->qty,
            $this->total,
            Status::DONE
        );
    }
}


/*
========================
LAYER 2 — APPLICATION
========================
*/

// Service → mengatur alur proses
class Service {

    // function untuk membuat order baru
    public function create(string $user, int $qty, int $price): Order {

        // buat object Money dari price
        $money = new Money($price);

        // hitung total (price * qty)
        $total = $money->total($qty);

        // return Order dengan status awal PENDING
        return new Order($user, $qty, $total, Status::PENDING);
    }
}


/*
========================
LAYER 3 — INFRASTRUCTURE
========================
*/

// Simulasi penyimpanan data (tidak pakai database)
class Repo {

    private array $data = []; // array untuk simpan order

    // simpan order ke array
    public function save(Order $o): void {
        $this->data[] = $o;
    }

    // ambil semua data
    public function all(): array {
        return $this->data;
    }
}


/*
========================
LAYER 4 — PRESENTATION
========================
*/

try {

    $svc = new Service(); // inisialisasi service
    $repo = new Repo();   // inisialisasi repository

    // 1. buat order
    $order = $svc->create("Budi", 2, 100);

    // 2. bayar order
    $order = $order->pay();

    // 3. selesaikan order
    $order = $order->done();

    // 4. simpan ke repository
    $repo->save($order);

    // 5. tampilkan data
    print_r($repo->all());

} catch (Exception $e) {

    // kalau error → tampilkan pesan
    echo $e->getMessage();
}