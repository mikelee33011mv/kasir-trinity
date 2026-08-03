document.addEventListener('DOMContentLoaded', function() {

    const menuBtn = document.getElementById('openMenu');
    const modal = document.getElementById('modalMenu');
    const closeBtn = document.getElementById('closeModalMenu');

    if(!menuBtn || !modal || !closeBtn) return;
    
    menuBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
    })
    closeBtn.addEventListener('click', () => {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    })
    
    
    // atur harga
    const harga = document.getElementById('harga');
    harga.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
    
        if(value) {
            e.target.value = new Intl.NumberFormat('id-ID').format(value);
        } else {
            e.target.value = '';
        }
    })
})

// modal edit
document.addEventListener("DOMContentLoaded", function() {
    const menuEdit = document.getElementById('editMenu');
    const formEdit = document.getElementById('formEdit');

    document.querySelectorAll('.btnEdit').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            const kategori = this.dataset.kategori;
            const harga = this.dataset.harga;
            const gambar = this.dataset.gambar;
            const menuId = document.getElementById('menu_id');



                formEdit.action = `/menu/${id}`;

                
            menuEdit.classList.remove('hidden');
            menuEdit.classList.add('flex');

            document.getElementById('namaEdit').value = nama;
            document.getElementById('kategoriEdit').value = kategori;
            document.getElementById('hargaEdit').value = harga;
            document.getElementById('previewGambar').src = gambar;
        })
    })

    const editMenuId = document.getElementById('menu_id');
    if (editMenuId && editMenuId.value) {
        const btn = document.querySelector(
            `.btnEdit[data-id="${editMenuId.value}"]`
        );
        if (btn) {
            btn.click();
        }

    }
    const closeMdl = document.getElementById('closeMdlDlt')
    if (!closeMdl) return;
     closeMdl.addEventListener('click', function() {
        menuEdit.classList.remove('flex');
        menuEdit.classList.add('hidden');
    })
})

// delete
document.addEventListener("DOMContentLoaded", function() {
    const deleteMdl = document.getElementById('openDelete');
    const dltForm = document.getElementById('formDelete');
    
    document.querySelectorAll('.btnDelete').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;

            dltForm.action = `/menu/${id}/delete`;
            console.log(nama)

            document.getElementById('menu').textContent = nama

            deleteMdl.classList.remove('hidden');
            deleteMdl.classList.add('flex');
        })
    })
    const closeBtnDlt = document.getElementById('closeDltBtn');
    if(!closeBtnDlt) return;
    closeBtnDlt.addEventListener('click', function() {
        deleteMdl.classList.remove('flex');
            deleteMdl.classList.add('hidden');
    })
})

