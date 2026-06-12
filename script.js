const preview = document.getElementById("preview");
const notif = document.getElementById('notif');

function showPass(a) {
    const x = document.getElementById("password");
    x.type = x.type == "text" ? 'password' : 'text';
    if (a) {
        const y = document.getElementById("passwordConfirm");
        y.type = y.type == "text" ? 'password' : 'text';
    }
    checkIcon();
}

function checkIcon() {
    const checkIcon = document.getElementById("checkIcon");
    checkIcon.innerHTML = checkIcon.innerHTML == '✔' ? '' :'✔';
}

window.addEventListener('DOMContentLoaded', () => {
    document.querySelector('form').addEventListener('submit', validateForm);
});

function validateLR(event,isR) {
    const EEM = document.getElementById("EEM");
    const PEM = document.getElementById("PEM");
    if (isR) {
        const NEM = document.getElementById("NEM");
        const CPEM = document.getElementById("CPEM");
        if (document.getElementById("name").value.length == 0) {
            canSubmit = false;
            NEM.innerHTML = '*Required';
        } else NEM.innerHTML = '';
        if (document.getElementById("passwordConfirm").value == 0) {
            canSubmit = false;
            CPEM.innerHTML = '*Required';
        } else CPEM.innerHTML = '';
    }
    
    if (document.getElementById("email").value.length == 0) {
        canSubmit = false;
        EEM.innerHTML = '*Required';
    } else EEM.innerHTML = '';
    if (document.getElementById("password").value == 0) {
        canSubmit = false;
        PEM.innerHTML = '*Required';
    } else PEM.innerHTML = '';
    
    if (!canSubmit) event.preventDefault();
    canSubmit = true;
}

window.addEventListener('DOMContentLoaded', () => {
    document.querySelector('form').addEventListener('submit', validateForm);
});

function validateForm(event) {
    const NEM = document.getElementById("NEM");
    const GEM = document.getElementById("GEM");
    const BDEM = document.getElementById("BDEM");
    const BPEM = document.getElementById("BPEM");
    const AEM = document.getElementById("AEM");
    const IEM = document.getElementById("IEM");
    
    if (document.getElementById("fullName").value.length == 0) {
        canSubmit = false;
        NEM.innerHTML = '*Required';
    } else NEM.innerHTML = '';
    if (document.getElementById("gender").value == 0) {
        canSubmit = false;
        GEM.innerHTML = '*Required';
    } else GEM.innerHTML = '';
    if (document.getElementById("birthDate").value.length == 0) {
        canSubmit = false;
        BDEM.innerHTML = '*Required';
    } else BDEM.innerHTML = '';
    if (document.getElementById("birthPlace").value.length == 0) {
        canSubmit = false;
        BPEM.innerHTML = '*Required';
    } else BPEM.innerHTML = '';
    if (document.getElementById("address").value.length == 0) {
        canSubmit = false;
        AEM.innerHTML = '*Required';
    } else AEM.innerHTML = '';
    if (document.getElementById("image").value == '') {
        canSubmit = false;
        IEM.innerHTML = '*Required';
    } else IEM.innerHTML = '';

    if (!canSubmit) event.preventDefault();
    canSubmit = true;
}

function previewImage(event,inputE) {
    var proceed = true;
    var errtext = '';
    var errnum = 0;
    const file = event.target.files[0];
    if (!file) {
        inputE.files = previewImage.last;
        return;
    }
    const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/gif'];
    if (!validTypes.includes(file.type)) {
        errtext += "Unsupported or Invalid Image File";
        errnum += 1;
    }
    if (file.size > 3 * 1024 * 1024) {
        if (errtext != '') errtext += "<br>";
        errtext += "Image Size is Too Large (max 3MB)";
        errnum += 1;
    }
    errnum = errnum > 1 ? `(${errnum})` : '';
    if (errtext != '') {
        notif.innerHTML = `<span class='notif' id='dn'><h3>WARNING! ${errnum}</h3>${errtext}</span>`;
        proceed = false;
    }
    if (proceed) {
        preview.src = URL.createObjectURL(file);
        preview.onload = () => {
            URL.revokeObjectURL(preview.src);
        };
        previewImage.last = inputE.files;
        notif.innerHTML = "<span class='notif' id='dn'><h3>Notification!</h3>Image Uploaded Successfully</span>";
        preview.style.opacity = '1';
        setTimeout(function() {
            preview.style.opacity = '0';
        }, 2000);
    } else {
        inputE.value = '';
        inputE.files = previewImage.last;
    }
}