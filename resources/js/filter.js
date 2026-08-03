const kategori = document.querySelectorAll('.kategori')
const menu = document.querySelectorAll('.menu')
const cariProduk = document.getElementById('cari-produk')
const namaMenu = document.querySelectorAll('nama')

kategori.forEach(item => {
    item.addEventListener('click', function() {

        kategori.forEach(k => {
            k.classList.remove('bg-blue-600', 'text-white');
            k.classList.add('bg-white', 'text-black');
        })

        item.classList.remove('bg-white', 'text-black');
        item.classList.add('bg-blue-600', 'text-white', 'transition-all', 'duration-200')

        
        const text = item.dataset.kategori;

        menu.forEach(m => {

            if(text === "semua" || m.dataset.kategori === text) {
                m.classList.remove('opacity-0', 'scale-95')
                m.classList.add('opacity-100', 'scale-100')

                setTimeout( () => {
                    m.classList.remove('hidden')
                }, 500)
            } else {
                m.classList.remove('opacity-100', 'scale-100');
                m.classList.add('opacity-0', 'scale-0');

                setTimeout( ()=> {
                    m.classList.add('hidden')
                }, 300)
            }
        })
    })
})

if(cariProduk) {
    cariProduk.addEventListener('keyup', function () {
    
        const keyword = cariProduk.value.toLowerCase();
    
        menu.forEach(item => {
    
            const nama = item.dataset.nama.toLowerCase();
    
            if (nama.includes(keyword)) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
    
        });
    
    });
}