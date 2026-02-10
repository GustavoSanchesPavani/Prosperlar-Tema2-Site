// Ícones e interações básicas
document.addEventListener('DOMContentLoaded', () => {
	lucide.createIcons();

	const barra = document.getElementById('barra-navegacao');
	const botaoMenu = document.getElementById('botao-menu-mobile');
	const menuMobile = document.getElementById('menu-mobile');
	const iconeMenu = document.getElementById('icone-menu');
	const linksMobile = document.querySelectorAll('.link-mobile');

	const alternarMenu = () => {
		const aberto = menuMobile.classList.toggle('aberto');
		iconeMenu.setAttribute('data-lucide', aberto ? 'x' : 'menu');
		lucide.createIcons();
	};

	const aoRolar = () => {
		if (window.scrollY > 50) {
			barra.classList.add('barra-rolada');
		} else {
			barra.classList.remove('barra-rolada');
		}
	};

	// Scroll suave nos links de navegação
	const linksNavegacao = document.querySelectorAll('a[href^="#"]');
	linksNavegacao.forEach(link => {
		link.addEventListener('click', (e) => {
			const href = link.getAttribute('href');
			if (href !== '#' && href !== '#contato') {
				e.preventDefault();
				const elemento = document.querySelector(href);
				if (elemento) {
					elemento.scrollIntoView({
						behavior: 'smooth',
						block: 'start'
					});
				}
			}
		});
	});

	botaoMenu.addEventListener('click', alternarMenu);
	linksMobile.forEach(link => link.addEventListener('click', () => {
		menuMobile.classList.remove('aberto');
		iconeMenu.setAttribute('data-lucide', 'menu');
		lucide.createIcons();
	}));

	window.addEventListener('scroll', aoRolar);
	aoRolar();
});
