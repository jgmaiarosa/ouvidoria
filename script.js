// Seleciona os botões do painel verde
const signUpButton = document.getElementById('signUp'); // Botão "Cadastrar"
const signInButton = document.getElementById('signIn'); // Botão "Entrar"
// Seleciona o container principal
const container = document.getElementById('container');
// Ao clicar em "Cadastrar", move o painel para a esquerda
signUpButton.addEventListener('click', (e) => {
  e.preventDefault();
  container.classList.add('right-panel-active');
});
// Ao clicar em "Entrar", move o painel para a direita
signInButton.addEventListener('click', (e) => {
  e.preventDefault();
  container.classList.remove('right-panel-active');
});