function turnValid(htmlElement){
    htmlElement.classList.remove('is-invalid');
    htmlElement.classList.remove('is-valid');
    htmlElement.classList.add('is-valid');
}

function turnInvalid(htmlElement){
    htmlElement.classList.remove('is-invalid');
    htmlElement.classList.remove('is-valid');
    htmlElement.classList.add('is-invalid');
}
