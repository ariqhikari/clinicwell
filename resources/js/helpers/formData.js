export function objectToFormData(json, formData, parentKey) {
    formData = formData || new FormData();

    for (let key in json) {
        if (json.hasOwnProperty(key)) {
            let propName = parentKey ? `${parentKey}[${key}]` : key;
            if (typeof json[key] === 'object' && !(json[key] instanceof File)) {
                objectToFormData(json[key], formData, propName);
            } else {
                formData.append(propName, json[key]);
            }
        }
    }

    return formData;
}

