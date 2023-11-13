import Axios from 'axios';

const endPointChain   = process.env.VUE_APP_ENPOINT_BACKEND
const endPointCt   = process.env.VUE_APP_ENPOINT_BACKEND_CT
const endPointFp   = process.env.VUE_APP_ENPOINT_BACKEND_FP
const endPointGt   = process.env.VUE_APP_ENPOINT_BACKEND_GT
const endPointRm   = process.env.VUE_APP_ENPOINT_BACKEND_RM

// const endPointWhatsapp   = process.env.VUE_APP_ENPOINT_WHATSAPP

// VUE_APP_ENPOINT_BACKEND_CT="https://control-tower-api-development-kmpl7urr3a-as.a.run.app/"
// VUE_APP_ENPOINT_BACKEND_FP="https://finance-bukti-potong-development-kmpl7urr3a-as.a.run.app/"
// VUE_APP_ENPOINT_BACKEND_GT="https://gate-api-development-kmpl7urr3a-as.a.run.app/"

export function setSessionChainToken(token) {

    
    let formData = new FormData();
    formData.append("session_value", token);


    const baseURIChain    = endPointChain + "store-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "store-session?token=_cilukba_";

    Axios.post(baseURIChain, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
}

export function clearSessionChainToken(token) {
    let formData = new FormData();
    formData.append("session_value", token);

    const baseURIChain    = endPointChain + "destroy-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "destroy-session?token=_cilukba_";

    Axios.post(baseURIChain, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
    
}


export function clearSessionRmToken(token) {
    let formData = new FormData();
    formData.append("session_value", token);

    const baseURIChain    = endPointRm + "destroy-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "destroy-session?token=_cilukba_";

    Axios.post(baseURIChain, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
    
}



export function setSessionCtToken(token) {

    
    let formData = new FormData();
    formData.append("session_value", token);


    const baseURI    = endPointCt + "store-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "store-session?token=_cilukba_";

    Axios.post(baseURI, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
}

export function clearSessionCtToken(token) {
    let formData = new FormData();
    formData.append("session_value", token);

    const baseURI    = endPointCt + "destroy-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "destroy-session?token=_cilukba_";

    Axios.post(baseURI, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
    
}



export function setSessionFpToken(token) {

    
    let formData = new FormData();
    formData.append("session_value", token);


    const baseURI    = endPointFp + "store-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "store-session?token=_cilukba_";

    Axios.post(baseURI, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
}

export function clearSessionFpToken(token) {
    let formData = new FormData();
    formData.append("session_value", token);

    const baseURI    = endPointFp + "destroy-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "destroy-session?token=_cilukba_";

    Axios.post(baseURI, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
    
}

export function setSessionGtToken(token) {

    
    let formData = new FormData();
    formData.append("session_value", token);


    const baseURI    = endPointGt + "store-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "store-session?token=_cilukba_";

    Axios.post(baseURI, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
}

export function clearSessionGtToken(token) {
    let formData = new FormData();
    formData.append("session_value", token);

    const baseURI    = endPointGt + "destroy-session?token=_cilukba_";
    // const baseURIWhatsapp   = endPointWhatsapp + "destroy-session?token=_cilukba_";

    Axios.post(baseURI, formData).then((response) => {
        console.log(response)
    });
    // Axios.post(baseURIWhatsapp, formData).then((response) => {
    //     console.log(response)
    // });
    
}
