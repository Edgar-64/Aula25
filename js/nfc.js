async function lerNFC() {

    if (!("NDEFReader" in window)) {

        alert(
            "Seu celular ou navegador não possui suporte ao Web NFC."
        );

        return;
    }

    try {

        const ndef = new NDEFReader();

        await ndef.scan();

        alert("Aproxime a tag NFC do celular.");

        ndef.addEventListener(
            "reading",
            ({ serialNumber }) => {

                console.log(
                    "Tag encontrada:",
                    serialNumber
                );

                const campo =
                    document.getElementById("tag_nfc");

                if (campo) {

                    campo.value = serialNumber;
                }

                alert(
                    "Tag NFC identificada!"
                );
            }
        );

    } catch (erro) {

        console.error(erro);

        alert(
            "Não foi possível iniciar o NFC."
        );
    }
}


async function registrarPresenca() {

    if (!("NDEFReader" in window)) {

        alert(
            "Seu celular ou navegador não possui suporte ao NFC."
        );

        return;
    }

    try {

        const ndef = new NDEFReader();

        await ndef.scan();

        const resultado =
            document.getElementById("resultado");

        resultado.innerText =
            "Aproxime o celular da tag NFC da sala...";

        ndef.addEventListener(
            "reading",
            async ({ serialNumber }) => {

                console.log(
                    "Tag da sala:",
                    serialNumber
                );

                resultado.innerText =
                    "Tag identificada. Registrando presença...";

                try {

                    const resposta = await fetch(
                        "api/registrar_presenca.php",
                        {
                            method: "POST",

                            headers: {
                                "Content-Type":
                                    "application/json"
                            },

                            body: JSON.stringify({
                                tag_nfc: serialNumber
                            })
                        }
                    );

                    const dados =
                        await resposta.json();

                    resultado.innerText =
                        dados.mensagem;

                } catch (erro) {

                    console.error(erro);

                    resultado.innerText =
                        "Erro ao registrar presença.";
                }
            }
        );

    } catch (erro) {

        console.error(erro);

        alert(
            "Não foi possível acessar o NFC."
        );
    }
}