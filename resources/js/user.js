document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('openUser');
    const modalUser = document.getElementById('modalUser');
    const closeUser = document.getElementById('closeUser');

    if (!btn || !closeUser) return;

    btn.addEventListener('click', function () {
       modalUser.classList.remove('hidden');
       modalUser.classList.add('flex')
    });

    closeUser.addEventListener('click', function() {
        modalUser.classList.remove('flex');
        modalUser.classList.add('hidden')
    })


    const role = document.getElementById('role');
    const emailField = document.getElementById('email_field');

    function toggleEmailField() {
        if (role.value === 'admin') {
            emailField.classList.remove('hidden');
        } else {
            emailField.classList.add('hidden');
        }
    }
    role.addEventListener('change', toggleEmailField);
    toggleEmailField();

    const modalEdit = document.getElementById('modalEdit');
    const formEdit = document.getElementById('formEdit');
    const editId = document.getElementById('edit_id');
    const editName = document.getElementById('edit_name');
    const editUsername = document.getElementById('edit_username');
    const closeEditBtn = document.getElementById('closeEditButton');
    const closeEdit = document.getElementById('closeEdit');

    document.querySelectorAll('.btnEdit').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const username = this.dataset.username;

            editId.value = id;
            editName.value = name;
            editUsername.value = username;

            formEdit.action = `/user/${id}`;

            modalEdit.classList.remove('hidden');
            modalEdit.classList.add('flex');

        });

    });


    closeEdit.addEventListener('click', () => {
        modalEdit.classList.add('hidden');
        modalEdit.classList.remove('flex');
    });
    closeEditBtn.addEventListener('click', () => {
        modalEdit.classList.add('hidden');
        modalEdit.classList.remove('flex');
    });
});