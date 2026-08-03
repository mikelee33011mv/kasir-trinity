let cart = [];

const cartContainer = document.getElementById('cart-items');
const subtotalElement = document.getElementById('subtotal');
const totalElement = document.getElementById('total');
let pendingTransaction = null;

console.log("global cart", cart)

if(cartContainer) {
    if(cart.length === 0) {
        cartContainer.innerHTML = `
                <div class="flex flex-col items-center justify-center py-10 text-center">
                    <i class="fa-solid fa-cart-shopping text-5xl text-gray-300 mb-3"></i>
                    <p class="text-lg font-semibold text-gray-500">
                        Keranjang Kosong
                    </p>
                    <p class="text-sm text-gray-400">
                        Silakan pilih menu untuk memulai transaksi
                    </p>
                </div>
            `;
    }
}

document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.dataset.id;
        const nama = this.dataset.nama;
        const harga = parseInt(this.dataset.harga);
        const gambar = this.dataset.gambar;

        const existingItem = cart.find(item => item.id == id);

        if(existingItem) {
            existingItem.qty += 1;
        } else {
            cart.push({ id, nama, harga, gambar, qty: 1 });
        }
        renderCart();
    });
});

function renderCart() {
    cartContainer.innerHTML = '';
    let subtotal = 0;

    cart.forEach(item => {
        const itemSubtotal = item.harga * item.qty;
        subtotal += itemSubtotal;

        cartContainer.innerHTML += `
            <div class="flex items-center gap-4 mb-6">
                <img src="${item.gambar}" class="w-16 h-16 rounded-lg object-cover">
                <div class="flex-1">
                    <h4 class="font-medium">${item.nama}</h4>
                    <p class="text-gray-500 text-sm">Rp ${item.harga.toLocaleString()}</p>
                    <div class="flex items-center mt-2 border rounded-lg w-fit">
                        <button onclick="changeQty(${item.id}, -1)" class="px-3 py-1">-</button>
                        <span class="px-4">${item.qty}</span>
                        <button onclick="changeQty(${item.id}, 1)" class="px-3 py-1">+</button>
                    </div>
                </div>
                <span class="font-semibold">Rp ${itemSubtotal.toLocaleString()}</span>
            </div>
        `;
    })
    totalElement.innerText = "Rp " + subtotal.toLocaleString();

    console.log('saat render', cart)

    
        if(cart.length === 0) {
             cartContainer.innerHTML = `
                <div class="flex flex-col items-center justify-center py-10 text-center">
                    <i class="fa-solid fa-cart-shopping text-5xl text-gray-300 mb-3"></i>
                    <p class="text-lg font-semibold text-gray-500">
                        Keranjang Kosong
                    </p>
                    <p class="text-sm text-gray-400">
                        Silakan pilih menu untuk memulai transaksi
                    </p>
                </div>
            `;
            return;
        }
}

window.changeQty = function (id, amount) {
    const item = cart.find(item => item.id == id);
    if(!item) return;

    item.qty += amount;

    if(item.qty <= 0) {
        cart = cart.filter(item => item.id != id);
    }

    renderCart();
}
const reset = document.getElementById('reset-cart');
if(reset) {
    reset.addEventListener('click', function() {
        cart = [];
        console.log('setelah reset cart', cart.length)
        cartContainer.innerHTML = 'Kosong';
        renderCart();
        resetPaymentModal();
    })
}  


// pembayaran
const btnBayar = document.getElementById('btn-bayar');
const modalBayar = document.getElementById('modal-bayar');
const modalTotal = document.getElementById('modal-total');
const cashSection = document.getElementById('cash-section');
const cashInput = document.getElementById('cash-input');
const changeAmount = document.getElementById('change-amount');
const cashWarning = document.getElementById('cash-warning');
const btnCash = document.getElementById('btn-cash');
const btnConfirm = document.getElementById('btn-confirm')
const closePayment = document.getElementById('close-payment')

// Misalnya total diambil dari cart
function getCartTotal() {
    return cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
}

// Saat klik tombol Bayar
if(btnBayar || btnCash || cashInput) {

    btnBayar.addEventListener('click', function() {
        if(cart.length === 0) {
            alert('keranjang kosong')
            return;
        }
        const total = getCartTotal();
        modalTotal.innerText = "Rp " + total.toLocaleString();
    
        modalBayar.classList.remove('hidden');
        modalBayar.classList.add('flex');
    });
    
    btnCash.addEventListener('click', function() {
        cashSection.classList.remove('hidden');
    });
    
    cashInput.addEventListener('input', function() {
        const total = getCartTotal();
        const uang = parseInt(this.value) || 0;
    
        const kembali = uang - total;
    
        if(kembali < 0) {
            changeAmount.innerText = "Rp 0";
            cashWarning.classList.remove('hidden');
            btnConfirm.disabled = true
        } else {
            changeAmount.innerText = "Rp " + kembali.toLocaleString();
            cashWarning.classList.add('hidden');
            btnConfirm.disabled = false
        }
    });
}

const metode = document.querySelectorAll('.metode');
let selectedMethod = null;

metode.forEach(button => {
    button.addEventListener('click', function() {

        selectedMethod = this.dataset.method;

        metode.forEach(btn => {
            btn.classList.remove('border-blue-600','text-blue-600');
            btn.classList.add('border-gray-500');
        });

        this.classList.remove('border-gray-500');
        this.classList.add('border-blue-600','text-blue-600', 'bg-blue-50');

        if (selectedMethod === 'cash') {
            cashSection.classList.remove('opacity-0','scale-95','pointer-events-none', 'hidden');
            cashSection.classList.add('opacity-100','scale-100', 'block');
            btnConfirm.disabled = true;
        } else {
            cashSection.classList.remove('opacity-100','scale-100', 'block');
            cashSection.classList.add('opacity-0','scale-95','pointer-events-none', 'hidden');
            btnConfirm.disabled = false;
        }
    });
});


if(btnConfirm) {

    btnConfirm.addEventListener('click', function() {
    
        if (!selectedMethod) {
            alert("Pilih metode pembayaran dulu!");
            return;
        }
    
        fetch('/transaksi/store', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
            },
            body: JSON.stringify({
                metode: selectedMethod,
                cart: cart
            })
        })
        .then(async (response) => {
    
            const data = await response.json();
    
            if (!response.ok) {
                console.error("Server Error Detail:", data);
                throw new Error(data.error || "Server error");
            }
    
            return data;
        })
        .then(data => {

            // console.log('Response:', data);
            modalBayar.classList.remove('flex');
            modalBayar.classList.add('hidden');
            if(data.type === 'cash') {
                finishTransaction(data.transaksi);
            }

            if(data.type === 'qris') {
                finishTransaction(data.transaksi);
                // btnConfirm.disabled = true;
                // pendingTransaction = data.transaksi;
                // console.log('Pending Transaction:', pendingTransaction);
                // showQrisModal(data);

            }

        })
        .catch(error => {
            console.error("Error:", error);
            btnConfirm.disabled = true;
            btnConfirm.innerText = 'Memproses...';
        });
    
        
    cartContainer.innerHTML = 'Kosong';
    
        
    });
}
//reset payment
    function resetPaymentModal() {
        selectedMethod = null;

        cashInput.value = '';
        changeAmount.innerText = '0';

        cashWarning.classList.add('hidden');

        cashSection.classList.add(
            'hidden',
            'opacity-0',
            'scale-95',
            'pointer-events-none'
        );

        document.querySelectorAll('.metode').forEach(btn => {
            btn.classList.remove(
                'border-blue-600',
                'bg-blue-50',
                'text-blue-600'
            );
        });

        btnConfirm.disabled = false;
        btnConfirm.innerText = 'Bayar';
    } 
//reset payment 
// finish transaction
function finishTransaction(transaksi) {
        showReceipt(transaksi);

        cart = [];
        selectedMethod = null;
        pendingTransaction = null;

        localStorage.removeItem('cart');

        renderCart();

        resetPaymentModal();
    }
// finish transaction
function showReceipt(transaksi) {
    
            
        // btnConfirm.disabled = true;
        // btnConfirm.classList.add('opacity-50', 'cursor-not-allowed');
        // btnConfirm.classList.add('hidden');
    
        let itemsHtml = '';
        let totalQty = 0;
    
        transaksi.detail_transaksi.forEach(item => {
            totalQty += item.qty;
    
            itemsHtml += `
                <div class="flex justify-between text-medium">
                    <span>${item.menu.nama} x${item.qty}</span>
                    <span>Rp ${Number(item.subtotal).toLocaleString()}</span>
                </div>
            `;
        });
    
        const receiptHtml = `
            <div id="receiptModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                <div class="bg-white w-80 p-6 rounded-lg shadow-2xl relative font-mono">
    
                    <!-- CLOSE BUTTON -->
                    <button id="closeReceiptBtn" 
                        class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-sm">
                        ✕
                    </button>
    
                    <!-- HEADER -->
                    <div class="text-center mb-3">
                        <h2 class="font-bold text-xl">WARKOP TRINITY</h2>
                        <p class="text-medium">Jl. Poros Samarinda No. 123</p>
                        <p class="text-medium">Telp: 0812-3456-7890</p>
                    </div>
    
                    <hr class="border-dashed my-2">
    
                    <!-- INFO -->
                    <div class="text-medium mb-2">
                        <div>Kode : ${transaksi.kode_transaksi}</div>
                        <div>Tanggal : ${new Date().toLocaleString()}</div>
                        <div>Metode : ${transaksi.metode_bayar}</div>
                    </div>
    
                    <hr class="border-dashed my-2">
    
                    <!-- ITEMS -->
                    <div class="space-y-1">
                        ${itemsHtml}
                    </div>
    
                    <hr class="border-dashed my-2">
    
                    <!-- TOTAL -->
                    <div class="text-sm">
                        <div class="flex justify-between">
                            <span>Total Item</span>
                            <span>${totalQty}</span>
                        </div>
                        <div class="flex justify-between font-bold text-base mt-1">
                            <span>TOTAL</span>
                            <span>Rp ${Number(transaksi.total).toLocaleString()}</span>
                        </div>
                    </div>
    
                    <hr class="border-dashed my-2">
    
                    <div class="text-center text-medium mt-2">
                        <p>Terima kasih atas kunjungan Anda</p>
                        <p>Semoga harimu menyenangkan</p>
                    </div>
    
                    <div class="mt-4 flex gap-2">
                        <button id="printBtn" 
                            class="flex-1 bg-blue-600 text-white py-2 rounded text-sm hover:bg-blue-700">
                            Print
                        </button>
                        <button id="close" onclick="closeReceipt()" 
                            class="flex-1 bg-gray-500 text-white py-2 rounded text-sm hover:bg-gray-600">
                            Close
                        </button>
                    </div>
    
                </div>
            </div>
        `;
    
        document.body.insertAdjacentHTML('beforeend', receiptHtml);
        document.getElementById('printBtn').addEventListener('click', () => window.print());
        document.getElementById('close').addEventListener('click', closeReceipt);
        document.getElementById('closeReceiptBtn').addEventListener('click', closeReceipt);
        
    }
// function showQrisModal(data) {
//     document.getElementById('qris-image').src = data.qr_url;

//     document.getElementById('invoice-number').innerText = data.kode_transaksi;

//     document.getElementById('modal-qris').classList.remove('hidden');
//     document.getElementById('modal-qris').classList.add('flex');

//     checkPaymentStatus(data.transaksi_id);
// }
const closeQris = document.getElementById('close-qris');
if(closeQris) { 
closeQris.addEventListener('click', async () => {

    document.getElementById('modal-qris').classList.add('hidden');

    try {

        await fetch(`/transaksi/cancel/${pendingTransaction.id}`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        });

    } catch (err) {
        console.error(err);
    }

});
}
window.closeReceipt =function() {
    const modal = document.getElementById('receiptModal');
    if (modal) modal.remove();
}
// cek status pembayaran setiap 5 detik
// function checkPaymentStatus(transaksiId)
// {
//     alert('CHECK PAYMENT STARTED');
//     console.log('checkPaymentStatus ID:', transaksiId);

//     const interval = setInterval(() => {

//         console.log('PING STATUS');

//         fetch(`/transaksi/status/${transaksiId}`)
//             .then(res => res.json())
//             .then(data => {

//                 console.log('STATUS RESPONSE:', data);

//                 const status = data.status || data.status_pembayaran;

//                 // Pembayaran berhasil
//                 if (status === 'paid') {
//                      clearInterval(interval);

//                         document.getElementById('modal-qris').classList.add('hidden');

//                         fetch(`/transaksi/${transaksiId}/receipt`)
//                             .then(res => res.json())
//                             .then(transaksi => {

//                                 finishTransaction(transaksi);

//                             });

//                 }

//                 // Pembayaran dibatalkan atau kedaluwarsa
//                 else if (status === 'cancelled' || status === 'expired') {
//                     clearInterval(interval);

//                     document.getElementById('modal-qris').classList.add('hidden');

                    
//                     alert('Pembayaran dibatalkan atau telah kedaluwarsa.');
//                    cart = [];
//                     selectedMethod = null;
//                     pendingTransaction = null;

//                     localStorage.removeItem('cart');

//                     renderCart();

//                     resetPaymentModal();
//                 }

//             })
//             .catch(err => {
//                 console.error(err);
//             });

//     }, 3000);
// }

if(closePayment) {
    closePayment.addEventListener('click', function() {
        modalBayar.classList.remove('flex');
        modalBayar.classList.add('hidden')
    })
}
