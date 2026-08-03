const modal = document.getElementById('modalTambahKategori');
const modalBox = document.getElementById('modalBox');
const btn = document.getElementById('tambahMdl');
const closeBtn = document.getElementById('tutupModalKategori');


if (btn && modal && modalBox) {

    btn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        setTimeout(() => {
            modalBox.classList.remove('scale-95', 'opacity-0');
            modalBox.classList.add('scale-100', 'opacity-100');
        }, 10);
    });

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    function closeModal() {
        modalBox.classList.add('scale-95', 'opacity-0');
        modalBox.classList.remove('scale-100', 'opacity-100');

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        },100);
    }
}

// edit modal

window.openEditModal = function(id, nama) {
    const editKat = document.getElementById('editKategori');
    editKat.classList.remove('hidden');
    editKat.classList.add('flex');

    console.log(document.getElementById('editNama'));
    document.getElementById('editNama').value = nama;

    document.getElementById('editForm').action = `/kategori/${id}`;
}
window.closeEditModal = function() {
    const editKat = document.getElementById('editKategori');
    editKat.classList.remove('flex');
    editKat.classList.add('hidden');
}
// pemberitahuan

document.addEventListener('DOMContentLoaded', function() {
    const modalN = document.getElementById('notificationModal');
    const content = document.getElementById('modalContent');
    
    if(!modalN || !content) return; 
    
    setTimeout( () => {
        content.classList.remove('scale-95', 'opacity-0')
        content.classList.add('scale-100', 'opacity-100')
    }, 300)
    setTimeout(() => {
        content.classList.add('scale-95', 'opacity-0')
        setTimeout(() => modalN.remove(), 1000)
    }, 1000);
})

