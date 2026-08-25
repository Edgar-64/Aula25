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

    const resultado = document.getElementById("resultado");

    if (!("NDEFReader" in window)) {

        resultado.textContent =
            "❌ Este dispositivo ou navegador não suporta NFC.";

        return;
    }

    try {

        resultado.textContent =
            "📱 Preparando leitor NFC...";

        const ndef = new NDEFReader();

        await ndef.scan();

        resultado.textContent =
            "📡 NFC ativado! Aproxime a tag da sala.";

        ndef.addEventListener("reading", async ({ serialNumber }) => {

            console.log("Tag detectada:", serialNumber);

            const tag = serialNumber.toUpperCase();

            resultado.textContent =
                "🔎 Verificando a tag da sala...";

            try {

                const resposta = await fetch(
                    "registrar_presenca.php",
                    {
                        method: "POST",

                        headers: {
                            "Content-Type": "application/json"
                        },

                        body: JSON.stringify({
                            tag_nfc: tag
                        })
                    }
                );

                const dados = await resposta.json();

                console.log("Servidor:", dados);

                if (dados.sucesso) {

                    resultado.textContent =
                        "✅ " +
                        dados.mensagem +
                        " Sala: " +
                        dados.sala;

                } else {

                    resultado.textContent =
                        "❌ " + dados.mensagem;

                }

            } catch (erro) {

                console.error(erro);

                resultado.textContent =
                    "❌ Erro ao comunicar com o servidor.";

            }

        });

    } catch (erro) {

        console.error(erro);

        resultado.textContent =
            "❌ Não foi possível iniciar o NFC: " +
            erro.message;
    }
}