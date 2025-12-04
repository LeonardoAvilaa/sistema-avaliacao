document.addEventListener("DOMContentLoaded", async () => {

    const perguntasDiv = document.getElementById("perguntas");
    const feedbackContainer = document.getElementById("feedbackContainer");
    const form = document.getElementById("formAvaliacao");

    // =========================================
    // CAPTURA O ID DO DISPOSITIVO
    // =========================================
    const urlParams = new URLSearchParams(window.location.search);
    let idDispositivo = urlParams.get("device");

    // =========================================
    // SE NÃO TIVER DEVICE → BUSCAR AUTOMATICAMENTE
    // =========================================
    if (!idDispositivo) {
        console.warn("Nenhum device encontrado. Buscando ID automático...");

        const r = await fetch("../src/api_publica/carregar_perguntas.php?device=auto");
        const dados = await r.json();

        if (dados && dados.menor_id) {
            window.location.href = `index.html?device=${dados.menor_id}`;
            return;  // PARA TUDO E REDIRECIONA
        } else {
            perguntasDiv.innerHTML = "<p>Nenhum dispositivo cadastrado!</p>";
            return;
        }
    }

    // =========================================
    // CONTROLE DE INATIVIDADE
    // =========================================
    const TEMPO = 20000;
    let timer = null;
    let indiceAtual = 0; 

    function iniciarTimer() {
        if (indiceAtual === 0) return; 
        clearTimeout(timer);

        timer = setTimeout(() => {
            window.location.href = `index.html?device=${idDispositivo}`;
        }, TEMPO);
    }

    function resetTimer() {
        clearTimeout(timer);
        iniciarTimer();
    }

    ["click", "touchstart", "keypress"].forEach(evt =>
        document.addEventListener(evt, resetTimer)
    );

    // =========================================
    // CARREGAR PERGUNTAS
    // =========================================
    const resposta = await fetch(`../src/api_publica/carregar_perguntas.php?device=${idDispositivo}`);
    const perguntas = await resposta.json();

    if (!perguntas.length) {
        perguntasDiv.innerHTML = "<p>Nenhuma pergunta cadastrada para este dispositivo.</p>";
        return;
    }

    let respostas = {};

    function mostrarPergunta() {
        perguntasDiv.innerHTML = "";

        const p = perguntas[indiceAtual];
        const bloco = document.createElement("div");

        bloco.classList.add("pergunta");
        bloco.innerHTML = `
            <h2>${p.texto}</h2>
            <div class="escala">
                ${Array.from({ length: 11 }, (_, i) => `
                    <label>
                        <input type="radio" name="resposta" value="${i}"> ${i}
                    </label>
                `).join("")}
            </div>
            <button id="proximo">Próximo</button>
        `;

        perguntasDiv.appendChild(bloco);

        iniciarTimer();

        document.getElementById("proximo").onclick = () => {
            resetTimer();

            const sel = document.querySelector('input[name="resposta"]:checked');
            if (!sel) {
                alert("Selecione uma nota!");
                return;
            }

            respostas[p.id_pergunta] = parseInt(sel.value);
            indiceAtual++;

            if (indiceAtual < perguntas.length) {
                mostrarPergunta();
            } else {
                mostrarFeedback();
            }
        };
    }

    function mostrarFeedback() {
        perguntasDiv.innerHTML = "<h2>Deixe um comentário, se quiser:</h2>";
        feedbackContainer.style.display = "block";
        iniciarTimer();
    }

    form.onsubmit = async (e) => {
        e.preventDefault();
        clearTimeout(timer);

        const feedback = document.getElementById("feedback").value;

        const resp = await fetch("../src/api_publica/salvar_resposta.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                respostas,
                feedback,
                id_dispositivo: idDispositivo
            })
        });

        const json = await resp.json();

        document.getElementById("mensagem").innerText = json.mensagem;
        form.style.display = "none";

        setTimeout(() => {
            window.location.href = `index.html?device=${idDispositivo}`;
        }, 5000);
    };

    mostrarPergunta();
});
