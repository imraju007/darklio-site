// Demo Toggle
const demoToggle = document.getElementById('demoToggle');
const demoContent = document.getElementById('demoContent');

if (demoToggle && demoContent) {
    demoToggle.addEventListener('click', () => {
        demoContent.classList.toggle('dark');
        const icon = demoToggle.querySelector('.toggle-icon');
    });
}
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mobileMenuContent = document.getElementById('mobileMenuContent');
if (mobileMenuBtn && mobileMenuContent) {
    mobileMenuBtn.addEventListener('click', () => {
        mobileMenuContent.classList.toggle('active');
        mobileMenuBtn.classList.toggle('is-open');
    });
}

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".faq-question").forEach(q => {
        q.onclick = () => {
            const item = q.closest(".faq-item");

            document.querySelectorAll(".faq-item").forEach(i =>
                i.classList.toggle("active", i === item && !i.classList.contains("active"))
            );
        };
    });

    document.querySelectorAll('.close[data-dismiss="alert"]').forEach(btn => {
        btn.addEventListener('click', (event) => {
            event.preventDefault();
            event.target.closest('.alert').remove();
        })
    });


    const copyLicenses = document.getElementsByClassName('copy-icon');

    if (copyLicenses.length > 0) {

        Array.from(copyLicenses).forEach(btn => {

            btn.addEventListener('click', (e) => {

                const container = e.target.closest('span[data-clipboard-text]');

                if (!container) return;

                const text = container.dataset.clipboardText;

                navigator.clipboard.writeText(text)
                    .then(() => {

                        // Create message element
                        const msg = document.createElement('span');
                        msg.className = 'copy-response-text';
                        msg.innerText = 'Copied';

                        container.appendChild(msg);

                        // Remove after 2 seconds
                        setTimeout(() => {
                            msg.remove();
                        }, 2000);

                    })
                    .catch(err => {
                        console.error("Failed to copy:", err);
                    });

            });

        });
    }


});

function openModal(e, id) {
    const modal = document.querySelector('.right-modal');
    const licence_data = window.darklio.licences.find(l => l.id === id)
    modal.querySelector('#modal-title').textContent = licence_data.licence_key;
    modal.querySelector('#modal-plan').textContent = licence_data.plan;

    const modal_items = modal.querySelector('#modal-items');
    modal_items.innerHTML = "";
    if (licence_data.domains) {
        licence_data.domains.forEach((item, index) => {
            modal_items.insertAdjacentHTML('beforeend', `
            <div class="modal-card" data-license-id="${id}" data-index="${index}">
                <a href="www.${item}" target="_blank">${item}</a>
                <button onclick="deleteItem(this, ${id}, ${index}, '${item}')">${window.darklio.delete_icon}</button>
            </div>
        `);
        });
    }

    modal.classList.toggle('active');
    document.body.classList.toggle('modal-open', modal.classList.contains('active'));
}

function closeModal() {
    const modal = document.querySelector('.right-modal');
    modal.classList.remove('active');
    document.body.classList.remove('modal-open');
}

function deleteItem(el, licenseId, index, domain) {
    const formData = new FormData();
    formData.append('licence_id', licenseId);
    formData.append('domain', domain);

    fetch(`${window.darklio.host}delete_domain`, {
        method: 'POST',
        body: formData,
    })
        .then(res => res.json())
        .then(data => {
            if(data.status === "true") {
                el.closest(`.modal-card[data-license-id="${licenseId}"][data-index="${index}"]`).remove();
                location.reload();
            }
        });
}


function downloadFile(link){
    const a = document.createElement('a'); // create a temporary <a>
    a.href = link;
    a.download = 'darklio_pro.zip';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}
