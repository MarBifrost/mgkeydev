// 1. ენის მართვის სისტემა (State)
let currentLang = localStorage.getItem('site_lang') || 'ge';

// 2. ტექსტებისა და ფლეისჰოლდერების თარგმნის ფუნქცია
function updatePageLanguage() {
    document.querySelectorAll('[data-lang-ge]').forEach(el => {
        const text = currentLang === 'ge'
            ? el.getAttribute('data-lang-ge')
            : el.getAttribute('data-lang-en');

            if (text !== null && el.innerText !== text) {
                el.innerText = text;
            }
    });

    document.querySelectorAll('[data-placeholder-ge]').forEach(el => {
        const placeholder = currentLang === 'ge'
            ? el.getAttribute('data-placeholder-ge')
            : el.getAttribute('data-placeholder-en');

        if (placeholder !== null && el.getAttribute('placeholder') !== placeholder) {
            el.setAttribute('placeholder', placeholder);
        }
    });
    
    const titleEl = document.querySelector('title[data-lang-ge]');
        if (titleEl) {
            const titleText = currentLang === 'ge'
                ? titleEl.getAttribute('data-lang-ge')
                : titleEl.getAttribute('data-lang-en');
            if (titleText) {
                document.title = titleText;
            }
        }

    // 2.1 მთლიანი HTML ბლოკების გადართვა (მაგ. ბლოგის სტატიის content,
    // სადაც ტექსტი rich-HTML-ია და data-lang-ge/data-lang-en + innerText
    // ვერ გამოდგება, რადგან დააზიანებდა ფორმატირებას).
    // გამოყენება: <div data-lang-block="ge">...</div> და <div data-lang-block="en">...</div>
    // ერთი და იგივე container-ში — ჩანს მხოლოდ ის, რომლის ენაც currentLang-ს ემთხვევა.
    document.querySelectorAll('[data-lang-block]').forEach(el => {
        const matches = el.getAttribute('data-lang-block') === currentLang;
        el.classList.toggle('hidden', !matches);
    });

    const langToggleBtn = document.getElementById('lang-toggle');
    if (langToggleBtn) {
        langToggleBtn.innerText = currentLang === 'ge' ? 'EN' : 'GE';
    }

    localStorage.setItem('site_lang', currentLang);

    if (window.lucide) {
        window.lucide.createIcons();
    }
}

// 3. წარმატების Toast-ის ჩვენება (ოპტიმიზებული requestAnimationFrame-ით)
function showSuccessToast() {
    const toast = document.getElementById('success-toast');
    if (!toast) return;

    toast.classList.remove('hidden');
    toast.classList.add('flex');

    // setTimeout(..., 20)-ის ნაცვლად ვიყენებთ ბრაუზერის მომდევნო კადრს
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-10', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
        });
    });

    setTimeout(() => {
        toast.classList.remove('translate-y-0', 'opacity-100');
        toast.classList.add('translate-y-10', 'opacity-0');

        setTimeout(() => {
            toast.classList.remove('flex');
            toast.classList.add('hidden');
        }, 300);
    }, 1000);
}

// 4. ფორმის გაგზავნა send_mail.php-ზე
function sendTelegramAlert(event, formElement) {
    event.preventDefault();

    const formData = new FormData(formElement);
    const submitButton = formElement.querySelector('button[type="submit"]');

    if (!submitButton) return;

    const originalButtonText = submitButton.innerText;

    submitButton.innerText = currentLang === 'ge' ? 'იგზავნება...' : 'Sending...';
    submitButton.disabled = true;

    fetch('./send_mail.php', {
        method: 'POST',
        body: formData
    })
        .then(async response => {
            const rawText = await response.text();
            let data;

            try {
                data = JSON.parse(rawText);
            } catch (error) {
                console.error('PHP raw response is not valid JSON:', rawText);
                throw new Error('Invalid JSON response from send_mail.php');
            }

            if (!response.ok) {
                console.error('send_mail.php error response:', data);
                throw new Error(data.message || `HTTP Error ${response.status}`);
            }

            return data;
        })
        .then(data => {
            const isSuccess = data.success === true || data.status === 'success';

            if (isSuccess) {
                formElement.reset();
                showSuccessToast();
            } else {
                console.error('Form submit failed:', data);
                alert(currentLang === 'ge'
                    ? 'შეცდომაა. გთხოვთ სცადოთ მოგვიანებით.'
                    : 'Something went wrong. Please try again later.');
            }
        })
        .catch(error => {
            console.error('Form Error:', error);
            alert(currentLang === 'ge'
                ? 'კავშირის შეცდომა.'
                : 'Connection error.');
        })
        .finally(() => {
            submitButton.disabled = false;
            submitButton.innerText = originalButtonText;
        });
}

// 5. გვერდის ჩატვირთვისას გაშვება (DOM Listeners)
document.addEventListener('DOMContentLoaded', () => {
    updatePageLanguage();

    const langToggleBtn = document.getElementById('lang-toggle');
    if (langToggleBtn) {
        langToggleBtn.addEventListener('click', () => {
            currentLang = currentLang === 'ge' ? 'en' : 'ge';
            updatePageLanguage();
        });
    }

    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    }

});