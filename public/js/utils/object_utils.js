function isEmpty(object){
    return object == null || object == undefined;
}

function isEmptyString(text){
    return isEmpty(text) || text.length == 0;
}
