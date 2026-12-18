document.addEventListener('DOMContentLoaded', function () {

    // ================== GLOBAL ==================
    const urlParams = new URLSearchParams(window.location.search);
    const yachtId = urlParams.get('id');

    // ================== STEP INIT ==================
    showStep(1);

    // ================== SCROLL TABS ==================
    const tabsContainer = document.getElementById("cruiseTabs");
    const prevBtn = document.getElementById("slidePrev");
    const nextBtn = document.getElementById("slideNext");

    if (tabsContainer && nextBtn && prevBtn) {
        const scrollStep = 250;

        nextBtn.addEventListener("click", () => {
            tabsContainer.scrollBy({ left: scrollStep, behavior: "smooth" });
        });

        prevBtn.addEventListener("click", () => {
            tabsContainer.scrollBy({ left: -scrollStep, behavior: "smooth" });
        });

        tabsContainer.addEventListener('scroll', () => {
            const maxScroll = tabsContainer.scrollWidth - tabsContainer.clientWidth;

            prevBtn.style.opacity = tabsContainer.scrollLeft <= 5 ? "0.3" : "1";
            prevBtn.style.pointerEvents = tabsContainer.scrollLeft <= 5 ? "none" : "auto";

            nextBtn.style.opacity = tabsContainer.scrollLeft >= (maxScroll - 5) ? "0.3" : "1";
            nextBtn.style.pointerEvents = tabsContainer.scrollLeft >= (maxScroll - 5) ? "none" : "auto";
        });

        prevBtn.style.opacity = "0.3";
    }

    // ================== FILTER PILLS ==================
    document.querySelectorAll('.filter-pill').forEach(pill => {
        pill.addEventListener('click', function () {
            document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // ================== CHECKBOX PRICE ==================
    document.querySelectorAll('.extra-service-check').forEach(cb => {
        cb.addEventListener('change', updateTotalPrice);
    });

    // ================== PASSWORD TOGGLE ==================
    const passInput = document.getElementById('loginPass');
    const toggleBtn = document.getElementById('togglePass');
    const eyeIcon = document.getElementById('eyeIcon');

    if (toggleBtn && passInput && eyeIcon) {
        toggleBtn.addEventListener('click', function () {
            const type = passInput.type === 'password' ? 'text' : 'password';
            passInput.type = type;
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    }

    // ================== BOOKING FORM ==================
    const bookingForm = document.getElementById("bookingForm");

    if (bookingForm) {
        bookingForm.addEventListener("submit", function (e) {
            e.preventDefault();

            updateTotalPrice();

            let formData = new FormData(this);
            formData.append("booking_submit", "1");

            fetch("detail_1.php?id=" + yachtId, {
                method: "POST",
                body: formData
            })
                .then(res => res.text())
                .then(data => {
                    console.log("Booking:", data);

                    if (data.trim() === "success") {
                        goToNextStep();
                    } else {
                        alert("Error: " + data);
                    }
                })
                .catch(err => console.log(err));
        });
    }

    // ================== FINAL FORM ==================
    // ================== FINAL FORM ==================
    const finalForm = document.getElementById("finalBookingForm");

    if (finalForm) {
        finalForm.addEventListener("submit", function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            formData.append('final_submit', '1');

            fetch("detail_1.php?id=" + yachtId, {
                method: "POST",
                body: formData
            })
            .then(res => res.text())
            .then(data => {
                if (data.trim().includes("success")) {
                    // Form hide
                    document.getElementById("form-section").style.display = "none";
                    // Food + Bill show
                    document.getElementById("food-section").style.display = "block";
                    if (document.getElementById("rightColumn")) {
                        document.getElementById("rightColumn").style.display = "block";
                    }
                    window.scrollTo({ top: 0, behavior: "smooth" });
                }
            });
        });
    }

    // ================== PACKAGE CARD SELECT ==================
    document.querySelectorAll('.package-card').forEach(card => {
        card.addEventListener('click', function (e) {
            if (e.target.tagName === 'A' || e.target.classList.contains('btn')) return;

            document.querySelectorAll('.package-card').forEach(c => c.classList.remove('package-selected'));
            this.classList.add('package-selected');
        });
    });

});


// ================== PRICE ==================
function updateTotalPrice() {
    const display = document.getElementById('total');
    const helper = document.getElementById('price_input');
    const hidden = document.getElementById('hidden_total_input');

    if (!helper) return;

    let base = parseFloat(helper.dataset.base) || 0;
    let extra = 0;

    document.querySelectorAll('.extra-service-check:checked').forEach(cb => {
        extra += parseFloat(cb.value);
    });

    let total = base + extra;

    if (display) {
        display.innerText = '$' + (total % 1 === 0 ? total : total.toFixed(2));
    }

    if (hidden) hidden.value = total;
    helper.value = total;
}


// ================== STEP ==================
function showStep(stepNumber) {
    const steps = document.querySelectorAll('.step');
    const contents = document.querySelectorAll('.step-content');

    contents.forEach((c, i) => {
        c.style.display = (i === stepNumber - 1) ? 'block' : 'none';
    });

    steps.forEach((step, i) => {
        const circle = step.querySelector('.circle');
        const num = i + 1;

        if (num < stepNumber) {
            step.classList.add('completed');
            step.classList.remove('active');
            circle.innerHTML = '<i class="fa-solid fa-check"></i>';
            circle.style.backgroundColor = '#79b6b6';
            circle.style.color = 'black';
        } else if (num === stepNumber) {
            step.classList.add('active');
            step.classList.remove('completed');
            circle.innerHTML = num;
        } else {
            step.classList.remove('active', 'completed');
            circle.innerHTML = num;
        }
    });
}

function goToNextStep() {
    const active = document.querySelector('.step.active');

    if (active) {
        const next = active.nextElementSibling?.nextElementSibling;

        if (next && next.classList.contains('step')) {
            const onclick = next.getAttribute('onclick');
            const num = onclick.match(/\d+/)[0];

            showStep(parseInt(num));
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }
}


// ================== SELECT ITEM ==================
function selectItem(type, id, el) {
    const section = el.closest('.row');

    section.querySelectorAll('.yacht-card-custom').forEach(card => {
        card.classList.remove('selected-item-active');
        card.style.border = "none";
    });

    el.classList.add('selected-item-active');
    el.style.border = "2px solid orange";

    let input = document.getElementById("selected_" + type + "_id");
    if (input) input.value = id;
}


// ================== VOUCHER ==================
function showVoucherInput() {
    document.getElementById('voucher-toggle-btn')?.classList.add('d-none');
    document.getElementById('voucher-input-group')?.classList.remove('d-none');
}

function hideVoucherInput() {
    document.getElementById('voucher-input-group')?.classList.add('d-none');
    document.getElementById('voucher-toggle-btn')?.classList.remove('d-none');
}

// ================== Switch Tab ==================

function switchTab(event, tabId) {
    const tabs = document.querySelectorAll('.pay-tab');
    tabs.forEach(tab => tab.classList.remove('active'));

    event.currentTarget.classList.add('active');

    const panes = document.querySelectorAll('.tab-pane');
    panes.forEach(pane => {
        pane.classList.remove('active-pane');
    });

    const activePane = document.getElementById(tabId);
    activePane.classList.add('active-pane');
}

// ================== SHOW & HIDE ==================


document.addEventListener("DOMContentLoaded", function () {

    const innerForm = document.getElementById("form-section");
    const foodSection = document.getElementById("food-section");
    const paymentSection = document.getElementById("payment-section");
    const confirmationSection = document.getElementById("confirmation-section");

    const leftColumn = document.querySelector(".col-md-8");
    const rightColumn = document.getElementById("rightColumn");
    const stepper = document.querySelector(".stepper");
    const bookingBar = document.querySelector(".booking-bar");

    const finalForm = document.getElementById("finalBookingForm");
    const placeOrderBtn = document.getElementById("placeOrderBtn");
    const confirmPaymentBtn = document.getElementById("confirmPaymentBtn");

    if (finalForm) {
        finalForm.addEventListener("submit", function (e) {
            e.preventDefault();

            if (innerForm) innerForm.style.display = "none";
            if (foodSection) foodSection.style.display = "block";
            if (rightColumn) rightColumn.style.display = "block";

            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    if (placeOrderBtn) {
        placeOrderBtn.addEventListener("click", function () {
            if (paymentSection) {
                paymentSection.style.display = "block";
                paymentSection.scrollIntoView({ behavior: "smooth" });
            }
        });
    }

    if (confirmPaymentBtn) {
        confirmPaymentBtn.addEventListener("click", function (e) {
            e.preventDefault();

            if (leftColumn) leftColumn.style.display = "none";
            if (rightColumn) rightColumn.style.display = "none";
            if (stepper) stepper.style.display = "none";
            if (bookingBar) bookingBar.style.display = "none";
            if (foodSection) foodSection.style.display = "none";
            if (paymentSection) paymentSection.style.display = "none";

            if (confirmationSection) {
                confirmationSection.style.display = "block";
            }

            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

});

// ================== SHOW & HIDE LOGIC ==================
document.addEventListener("DOMContentLoaded", function () {
    // Elements
const rightColumn = document.getElementById("rightColumn");
const confirmPaymentBtn = document.getElementById("confirmPaymentBtn");
const leftColumn = document.getElementById("leftColumn");
const stepper = document.getElementById("stepper");
const bookingBar = document.getElementById("bookingBar");
const foodSection = document.getElementById("food-section");
const paymentSection = document.getElementById("payment-section");
const confirmationSection = document.getElementById("confirmation-section");

   if (finalForm) {
        finalForm.addEventListener("submit", function (e) {
            e.preventDefault();
            
            if (innerForm) innerForm.classList.add("d-none");
            
            if (foodSection) foodSection.classList.remove("d-none");
            if (rightColumn) {
                rightColumn.classList.remove("d-none");
                rightColumn.classList.add("d-block");
            }

            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    if (placeOrderBtn) {
        placeOrderBtn.addEventListener("click", function () {
            if (paymentSection) {
                paymentSection.classList.remove("d-none");
                paymentSection.scrollIntoView({ behavior: "smooth" });
            }
        });
    }

if (confirmPaymentBtn) {
    confirmPaymentBtn.addEventListener("click", function(e) {
        e.preventDefault();

        [leftColumn, rightColumn, stepper, bookingBar, foodSection, paymentSection].forEach(el => {
            if (el) el.classList.add("d-none");
        });

        if (confirmationSection) {
            confirmationSection.classList.remove("d-none");
            confirmationSection.classList.add("d-block");
        }

        window.scrollTo({ top: 0, behavior: "smooth" });
    });
} });