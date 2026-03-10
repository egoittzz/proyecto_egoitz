function marcar(checkbox){
    const parrafo = checkbox && checkbox.previousElementSibling;
    if(!parrafo){
        return;
    }
    if(checkbox.checked){
        parrafo.style.textDecoration='line-through';
    }else{
        parrafo.style.textDecoration='';
    }
}