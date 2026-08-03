const button = document.querySelectorAll('.view-struk');
const modal = document.getElementById('modal-struk');
const detail = document.getElementById('detail-pesanan')
const closeBtn = document.getElementById('closeModal')

button.forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;

        fetch(`/transaksi/${id}`)
        .then(res => res.json())
        .then(data => {
            detail.innerHTML = "";

            data.detail.forEach(item => {
                detail.innerHTML += `
                <p class= "text-black font-semibold">${item.nama}</p>
                <div class="px-3 flex justify-between mb-3">
                    <p>${formatRupiah(item.harga)} x ${item.qty}</p>
                    <p>${formatRupiah(item.subtotal)}</p>
                </div>
                `
            });

            document.getElementById('total').innerHTML = formatRupiah(data.transaksi.total);
            document.getElementById('metode-bayar').innerHTML = data.transaksi.metode_bayar;

        })
        .catch(error => console.error('Error:', error));

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    })
})

if(closeBtn) {
    closeBtn.addEventListener('click', function() {
        modal.classList.remove('flex')
        modal.classList.add('hidden')
    })
}

function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(angka);
}