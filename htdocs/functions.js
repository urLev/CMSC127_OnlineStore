function toggleMode(mode, tableId = 'userTable'){
    const table = document.getElementById(tableId);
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

function confirmDelete(user, id){
    if(confirm('Are you sure you want to delete user #' + id + '?')){
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../crudOperations/delete.php';

        const typeInput = document.createElement('input');
        typeInput.type = 'hidden';
        typeInput.name = 'type';
        typeInput.value = user;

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
