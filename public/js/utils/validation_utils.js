function getFormElementSplitValue(elementId) {
    return document.getElementById(elementId).value.split(',');
}

function getFormElementValue(elementId) {
    return document.getElementById(elementId).value;
}

function validateSelect(selectItem) {
    return parseInt(selectItem.value) !== -1;
}

function validatePhone(phoneNumber) {
    if (isEmptyString(phoneNumber)) {
        return false;
    }
    let phoneRegex = RegExp(/\d{9}/g);
    return phoneRegex.test(phoneNumber);
}

function validateAddress(address) {
    if (isEmptyString(address)) {
        return false;
    }
    let addressRegex = RegExp(/[A-z ]{1,150}/g);
    return addressRegex.test(address);
}

function validateCommonText(commonText) {
    if (isEmptyString(commonText)) {
        return false;
    }
    let textRegex = RegExp(/[A-z]{1,40}/g);
    return textRegex.test(commonText);
}

function validateDNI(dni) {
    if (isEmptyString(dni)) {
        return false;
    }
    var numero, character, letra;
    var expresion_regular_dni = /^[XYZ]?\d{5,8}[A-Z]$/;

    dni = dni.toUpperCase();

    if (expresion_regular_dni.test(dni) === true) {
        numero = dni.substr(0, dni.length - 1);
        numero = numero.replace('X', 0);
        numero = numero.replace('Y', 1);
        numero = numero.replace('Z', 2);
        character = dni.substr(dni.length - 1, 1);
        numero = numero % 23;
        letra = 'TRWAGMYFPDXBNJZSQVHLCKET';
        letra = letra.substring(numero, numero + 1);
        if (letra != character) {
            return false;
        } else {
            return true;
        }
    } else {
        return false;
    }
}
