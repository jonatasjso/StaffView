// Variáveis do carrossel
let currentIndex = 0;
let cardsPerView = 4;
let autoRotateInterval;
let isAutoRotate = true;

// Atualizar carrossel
function atualizarCarrossel() {
  const track = document.getElementById("carouselTrack");
  const cards = document.querySelectorAll(".employee-card");
  const totalCards = cards.length;
  const totalPages = Math.ceil(totalCards / cardsPerView);

  // Atualizar posição
  const cardWidth = 300 + 20; // largura do card + gap
  track.style.transform = `translateX(-${
    currentIndex * cardsPerView * cardWidth
  }px)`;

  // Atualizar dots
  atualizarDots(totalPages);

  // Atualizar botões
  document.getElementById("prevBtn").disabled = currentIndex === 0;
  document.getElementById("nextBtn").disabled = currentIndex >= totalPages - 1;
}

// Atualizar dots do carrossel
function atualizarDots(totalPages) {
  const dotsContainer = document.getElementById("carouselDots");
  dotsContainer.innerHTML = "";

  for (let i = 0; i < totalPages; i++) {
    const dot = document.createElement("button");
    dot.className = `carousel-dot ${i === currentIndex ? "active" : ""}`;
    dot.addEventListener("click", () => {
      currentIndex = i;
      atualizarCarrossel();
    });
    dotsContainer.appendChild(dot);
  }
}

// Próxima página do carrossel
function proximaPagina() {
  const cards = document.querySelectorAll(".employee-card");
  const totalPages = Math.ceil(cards.length / cardsPerView);
  if (currentIndex < totalPages - 1) {
    currentIndex++;
    atualizarCarrossel();
  }
}

// Página anterior do carrossel
function paginaAnterior() {
  if (currentIndex > 0) {
    currentIndex--;
    atualizarCarrossel();
  }
}

// Iniciar rotação automática
function iniciarRotacaoAutomatica() {
  if (autoRotateInterval) clearInterval(autoRotateInterval);

  if (isAutoRotate) {
    autoRotateInterval = setInterval(() => {
      const cards = document.querySelectorAll(".employee-card");
      const totalPages = Math.ceil(cards.length / cardsPerView);
      if (currentIndex >= totalPages - 1) {
        currentIndex = 0;
      } else {
        currentIndex++;
      }
      atualizarCarrossel();
    }, 5000);
  }
}

// Função para pesquisa
function setupSearch() {
  const searchInput = document.getElementById("searchInput");
  const tableBody = document.getElementById("tableBody");
  const rows = tableBody.querySelectorAll("tr");

  searchInput.addEventListener("input", function (e) {
    const termo = e.target.value.toLowerCase();

    rows.forEach((row) => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(termo) ? "" : "none";
    });
  });
}

// Função para exportar dados
function exportarDados() {
  let csv =
    "EFETIVO,SUBDIVISÃO,LOCALIZAÇÃO,SERVIÇO,MISSÃO,FÉRIAS,RECESSO,ANIVERSÁRIO,STATUS\n";

  // Obter dados da tabela
  const rows = document.querySelectorAll("#tableBody tr");
  rows.forEach((row) => {
    const cells = row.querySelectorAll("td");
    const rowData = [];

    cells.forEach((cell, index) => {
      // Ignorar a última coluna (ações)
      if (index < cells.length - 1) {
        let text = cell.textContent.trim();
        // Remover ícones e manter apenas texto
        text = text.replace(/[\n\r]+/g, " ").replace(/\s+/g, " ");
        rowData.push(`"${text}"`);
      }
    });

    csv += rowData.join(",") + "\n";
  });

  const blob = new Blob([csv], {
    type: "text/csv;charset=utf-8;",
  });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = `efetivo-etic-${new Date().toISOString().split("T")[0]}.csv`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  window.URL.revokeObjectURL(url);

  alert("Dados exportados com sucesso!");
}

// Ajustar cards por visualização baseado no tamanho da tela
function ajustarCardsPorVisualizacao() {
  const largura = window.innerWidth;
  if (largura < 768) {
    cardsPerView = 1;
  } else if (largura < 1024) {
    cardsPerView = 2;
  } else if (largura < 1400) {
    cardsPerView = 3;
  } else {
    cardsPerView = 4;
  }
  atualizarCarrossel();
}

// Inicializar
document.addEventListener("DOMContentLoaded", function () {
  // Configurar carrossel
  ajustarCardsPorVisualizacao();
  atualizarCarrossel();

  // Configurar eventos do carrossel
  document.getElementById("prevBtn").addEventListener("click", paginaAnterior);
  document.getElementById("nextBtn").addEventListener("click", proximaPagina);

  // Configurar rotação automática
  const autoRotateCheckbox = document.getElementById("autoRotate");
  autoRotateCheckbox.addEventListener("change", function () {
    isAutoRotate = this.checked;
    iniciarRotacaoAutomatica();
  });

  // Iniciar rotação automática
  iniciarRotacaoAutomatica();

  // Configurar pesquisa
  setupSearch();

  // Ajustar responsividade
  window.addEventListener("resize", ajustarCardsPorVisualizacao);

  // Pausar rotação automática ao passar o mouse sobre o carrossel
  document
    .querySelector(".carousel-container")
    .addEventListener("mouseenter", () => {
      if (autoRotateInterval) clearInterval(autoRotateInterval);
    });

  document
    .querySelector(".carousel-container")
    .addEventListener("mouseleave", () => {
      if (isAutoRotate) iniciarRotacaoAutomatica();
    });
});
