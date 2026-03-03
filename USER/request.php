<?php
require '../function.php';
require '../cek.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="request.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Shopping Cart Request</title>

    <style>
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 20px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            animation: popUp 0.3s ease;
        }

        .modal-content button {
            margin-top: 15px;
            padding: 8px 15px;
            border: none;
            background-color: #ff4d4d;
            color: white;
            border-radius: 10px;
            cursor: pointer;
        }

        @keyframes popUp {
            from {
                transform: scale(0.5);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>

    <script>
        function addToCart() {
            const barang = document.getElementById("barang").value;
            const barangText = document.getElementById("barang").options[document.getElementById("barang").selectedIndex].text;
            const jumlah = document.getElementById("jumlah").value;

            if (!barang || jumlah <= 0) {
                alert("Pilih barang dan masukkan jumlah yang valid.");
                return;
            }

            const cartData = JSON.parse(localStorage.getItem("cart")) || [];
            cartData.push({ barang, barangText, jumlah });
            localStorage.setItem("cart", JSON.stringify(cartData));

            updateCartDisplay();
            document.getElementById("barang").value = "";
            document.getElementById("jumlah").value = "";
            toggleCart(true);
        }

        function removeRow(index) {
            const cartData = JSON.parse(localStorage.getItem("cart")) || [];
            cartData.splice(index, 1);
            localStorage.setItem("cart", JSON.stringify(cartData));
            updateCartDisplay();
        }

        function updateCartDisplay() {
            const cartData = JSON.parse(localStorage.getItem("cart")) || [];
            const tableBody = document.getElementById("cart-body");
            tableBody.innerHTML = "";

            cartData.forEach((item, index) => {
                const newRow = tableBody.insertRow();
                newRow.innerHTML = `
                <td>
                    <input type="hidden" name="barang[]" value="${item.barang}">${item.barangText}
                </td>
                <td>
                    <input type="hidden" name="jumlah[]" value="${item.jumlah}">${item.jumlah}
                </td>
                <td>
                    <button type="button" class="back-btn" onclick="removeRow(${index})">Hapus</button>
                </td>
            `;
            });
        }

        function toggleCart(forceShow = null) {
            const cart = document.getElementById("cart-overlay");
            if (forceShow === true) {
                cart.style.display = "block";
            } else if (forceShow === false) {
                cart.style.display = "none";
            } else {
                cart.style.display = cart.style.display === "block" ? "none" : "block";
            }
        }

        function clearCart() {
            localStorage.removeItem("cart");
            updateCartDisplay();
        }

        function closeModal() {
            document.getElementById("notifModal").style.display = "none";
            localStorage.removeItem("pendingBarang");
        }

        document.addEventListener("DOMContentLoaded", () => {
            updateCartDisplay();

            const urlParams = new URLSearchParams(window.location.search);
            const isPending = urlParams.get("pending");
            const pendingBarang = localStorage.getItem("pendingBarang");

            if (isPending && pendingBarang) {
                document.getElementById("notifMessage").innerText = `Barang "${pendingBarang}" sudah pernah direquest dan masih pending!`;
                document.getElementById("notifModal").style.display = "flex";
            }
        });
    </script>
</head>

<body>
    <form action="proses_request.php" method="POST">
        <h1>Request</h1>

        <div>
            <label for="barang">Pilih Barang</label>
            <select id="barang">
                <option value="">Pilih Barang</option>
                <?php
                $sql = "SELECT namabarang, stock FROM stock";
                $result = mysqli_query($con, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $namabarang = $row['namabarang'];
                        $stock = $row['stock'];
                        echo "<option value='$namabarang'>$namabarang (Stock: $stock)</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div>
            <label for="jumlah">Jumlah</label>
            <input type="number" id="jumlah" min="1">
        </div>

        <button type="button" onclick="addToCart()">Tambah ke Keranjang</button>

        <div class="cart-icon" onclick="toggleCart()">
            <img src="../image/keranjang.png" alt="Keranjang Belanja" />
        </div>

        <div id="cart-overlay" style="display: none;">
            <h2>Keranjang Belanja</h2>
            <table id="cart">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="cart-body">
                    <!-- Barang akan ditambahkan di sini -->
                </tbody>
            </table>
            <button type="submit">Kirim Permintaan</button>
        </div>

        <a href="index_user.php" class="back-btn">Back to Home</a>
    </form>

    <!-- Modal Notif -->
    <div id="notifModal" class="modal">
        <div class="modal-content">
            <p id="notifMessage"></p>
            <button onclick="closeModal()">Tutup</button>
        </div>
    </div>
</body>

</html>