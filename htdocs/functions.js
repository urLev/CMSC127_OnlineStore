function toggleMode(mode){
    const table = document.getElementById('userTable');
    const modifyClass = 'show-Modify'; 
    const deleteClass = 'show-Delete';

    if (mode === 'modify'){
        table.classList.remove(deleteClass);
        table.classList.toggle(modifyClass);
    } else {
        table.classList.remove(modifyClass);
        table.classList.toggle(deleteClass);
    }
}

function confirmDelete(user ,id){
    if(confirm('Are you sure you want to delete user #' + id + '?')){
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../crudOperations/delete.php'

        const typeInput = document.createElement('input');
        typeInput.type = 'hidden';
        typeInput.name = 'type';
        typeInput.value = type;

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = id;

        form.appendChild(typeInput);
        form.appendChild(idInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function denyAccess(e) {
    if (window.IS_ADMIN) {
        return true;
    }

    e.preventDefault();

    let p = document.getElementById('denied');
    if (!p) {
        p = document.createElement('div');
        p.id = 'denied';
        p.innerText = 'Access Denied';
        document.body.appendChild(p);
    }

    p.classList.add('show');
    setTimeout(() => p.classList.remove('show'), 2000);
    return false;
}