// ===== HEADER SCROLL EFFECT =====
const header = document.getElementById('header');
window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// ===== MOBILE MENU =====
const navToggle = document.getElementById('nav-toggle');
const navClose = document.getElementById('nav-close');
const navMenu = document.getElementById('nav-menu');
const navLinks = document.querySelectorAll('.nav__link');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        navMenu.classList.add('active');
    });
}

if (navClose) {
    navClose.addEventListener('click', () => {
        navMenu.classList.remove('active');
    });
}

navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('active');
    });
});

// ===== SMOOTH SCROLL =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const headerOffset = 80;
            const elementPosition = target.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// ===== FORM HANDLING =====
const forms = [
    document.getElementById('cotacaoFormDesktop'),
    document.getElementById('cotacaoFormMobile')
];

forms.forEach(form => {
    if (form) {
        // Phone mask functionality
        const telefoneInput = form.querySelector('input[name="telefone"]');
        if (telefoneInput) {
            telefoneInput.addEventListener('input', function (e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 11) value = value.slice(0, 11);

                if (value.length > 10) {
                    // Formato celular (11) 91234-5678
                    value = `(${value.slice(0, 2)}) ${value.slice(2, 7)}-${value.slice(7)}`;
                } else if (value.length > 6) {
                    // Formato fixo (11) 1234-5678
                    value = `(${value.slice(0, 2)}) ${value.slice(2, 6)}-${value.slice(6)}`;
                } else if (value.length > 2) {
                    value = `(${value.slice(0, 2)}) ${value.slice(2)}`;
                } else if (value.length > 0) {
                    value = `(${value}`;
                }
                e.target.value = value;
            });
        }

        // Submit handler
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;

            // Loading state
            submitBtn.textContent = 'Enviando...';
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.7';

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            fetch('enviar-cotacao.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(result => {
                    if (result.success) {
                        // Success state
                        submitBtn.textContent = '✓ Enviado com sucesso!';
                        submitBtn.style.background = '#10b981';
                        this.reset();

                        setTimeout(() => {
                            submitBtn.textContent = originalBtnText;
                            submitBtn.style.background = '';
                            submitBtn.disabled = false;
                            submitBtn.style.opacity = '1';
                        }, 4000);
                    } else {
                        throw new Error(result.message || 'Erro ao enviar');
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    submitBtn.textContent = '❌ Erro ao enviar. Tente novamente.';
                    submitBtn.style.background = '#ef4444';

                    setTimeout(() => {
                        submitBtn.textContent = originalBtnText;
                        submitBtn.style.background = '';
                        submitBtn.disabled = false;
                        submitBtn.style.opacity = '1';
                    }, 4000);
                });
        });
    }
});

// ===== SCROLL ANIMATIONS =====
const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.1
};

const fadeInElements = document.querySelectorAll('.stat-card, .servico-card, .hospital-card, .sobre__feature');

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            setTimeout(() => {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }, index * 100);
        }
    });
}, observerOptions);

fadeInElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 1.2s cubic-bezier(0.4, 0, 0.2, 1)';
    observer.observe(el);
});

// ===== ACTIVE NAV LINK =====
const sections = document.querySelectorAll('section[id]');

window.addEventListener('scroll', () => {
    const scrollY = window.pageYOffset;
    sections.forEach(section => {
        const sectionHeight = section.offsetHeight;
        const sectionTop = section.offsetTop - 100;
        const sectionId = section.getAttribute('id');
        const navLink = document.querySelector(`.nav__link[href="#${sectionId}"]`);

        if (navLink && scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
            document.querySelectorAll('.nav__link').forEach(link => link.classList.remove('active'));
            navLink.classList.add('active');
        }
    });
});

// ===== TOGGLE INFO CARDS =====
function toggleInfo(button) {
    const card = button.closest('.info-card');
    const hiddenContent = card.querySelector('.info-card__hidden');
    const btnText = button.querySelector('span');

    button.classList.toggle('active');
    hiddenContent.classList.toggle('show');

    if (hiddenContent.classList.contains('show')) {
        btnText.textContent = 'Ver menos';
    } else {
        btnText.textContent = 'Ver mais';
    }
}
