
        // Package Selection
        const packageOptions = document.querySelectorAll('.package-option');
        const packageInput = document.getElementById('package');
        const summaryPackage = document.getElementById('summary-package');
        const summaryTotal = document.getElementById('summary-total');
        
        packageOptions.forEach(option => {
            option.addEventListener('click', function() {
                packageOptions.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                
                const packageValue = this.getAttribute('data-package');
                packageInput.value = packageValue;
                
                // Update summary
                const packageName = this.querySelector('.package-name').textContent;
                const packagePrice = this.querySelector('.package-price').textContent;
                
                summaryPackage.textContent = packageName;
                summaryTotal.textContent = packagePrice;
            });
        });
        
        // Payment Method Selection
        const paymentOptions = document.querySelectorAll('.payment-option');
        const paymentInput = document.getElementById('payment_method');
        const summaryPayment = document.getElementById('summary-payment');
        
        paymentOptions.forEach(option => {
            option.addEventListener('click', function() {
                paymentOptions.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                
                const paymentValue = this.getAttribute('data-payment');
                paymentInput.value = paymentValue;
                
                // Update summary
                const paymentText = this.querySelector('div:last-child').textContent;
                summaryPayment.textContent = paymentText;
            });
        });
        
        // Update Summary in Real-time
        const domainInput = document.getElementById('domain_link');
        const dateInput = document.getElementById('tanggal_akad');
        const summaryDomain = document.getElementById('summary-domain');
        const summaryDate = document.getElementById('summary-date');
        
        domainInput.addEventListener('input', function() {
            summaryDomain.textContent = this.value || '-';
        });
        
        dateInput.addEventListener('change', function() {
            if (this.value) {
                const date = new Date(this.value);
                const options = { day: 'numeric', month: 'long', year: 'numeric' };
                summaryDate.textContent = date.toLocaleDateString('id-ID', options);
            } else {
                summaryDate.textContent = '-';
            }
        });
        
        // Form Submission
       // Form Submission
// Form Submission
// Form Submission
// Form Submission
document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Debug: Lihat nilai input
    const tanggalAkad = document.getElementById('tanggal_akad').value;
    console.log('🔍 DEBUG tanggal_akad value:', tanggalAkad);
    console.log('🔍 DEBUG tanggal_akad element:', document.getElementById('tanggal_akad'));

    // Validasi required fields sebelum submit
    const namaPria = document.getElementById('nama_pria').value;
    const namaWanita = document.getElementById('nama_wanita').value;
    const domainLink = document.getElementById('domain_link').value;

    if (!tanggalAkad) {
        showPopup("error", "Data Tidak Lengkap", "Tanggal akad nikah harus diisi");
        return;
    }

    if (!namaPria) {
        showPopup("error", "Data Tidak Lengkap", "Nama mempelai pria harus diisi");
        return;
    }

    if (!namaWanita) {
        showPopup("error", "Data Tidak Lengkap", "Nama mempelai wanita harus diisi");
        return;
    }

    if (!domainLink) {
        showPopup("error", "Data Tidak Lengkap", "Domain kustom harus diisi");
        return;
    }

    const formData = new FormData(this);
    
    // Debug: Tampilkan semua data FormData sebelum ditambah
    console.log('📋 DATA FORM SEBELUM DITAMBAH:');
    for (let [key, value] of formData.entries()) {
        console.log(key + ': ' + value);
    }

    formData.append('package', document.getElementById('package').value);
    formData.append('payment_method', document.getElementById('payment_method').value);
    formData.append('rekening', '1234567890');

    // Debug: Tampilkan semua data FormData setelah ditambah
    console.log('📋 DATA FORM SETELAH DITAMBAH:');
    for (let [key, value] of formData.entries()) {
        console.log(key + ': ' + value);
    }

    // Set default values untuk field yang required di database
    const defaultValues = {
        'nama_ayah_pria': '-',
        'nama_ibu_pria': '-',
        'nama_ayah_wanita': '-', 
        'nama_ibu_wanita': '-',
        'panggilan_pria': '',
        'panggilan_wanita': '',
        'lokasi_akad': '-',
        'lokasi_resepsi': '-',
        'waktu_akad': '',
        'waktu_resepsi': '',
        'tanggal_resepsi': ''
    };

    for (const [field, defaultValue] of Object.entries(defaultValues)) {
        if (!formData.get(field) || formData.get(field) === '') {
            formData.set(field, defaultValue);
            console.log(`✅ Set default for ${field}: ${defaultValue}`);
        }
    }

    // Pastikan tanggal_akad ada (double check)
    if (!formData.get('tanggal_akad')) {
        formData.set('tanggal_akad', tanggalAkad);
        console.log('✅ Force set tanggal_akad:', tanggalAkad);
    }

    console.log('🎯 FINAL tanggal_akad in FormData:', formData.get('tanggal_akad'));

    fetch('process/process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(text => {
        console.log("RAW RESPONSE:", text);
        
        let data;
        try {
            data = JSON.parse(text);
        } catch (err) {
            showPopup("error", "Kesalahan Server", "Server mengirimkan output tidak valid.");
            return;
        }

        if (data.status === "success") {
            showSuccessPopup();
        } else {
            showPopup("error", "Gagal", data.message);
        }
    })
    .catch((error) => {
        console.error("Fetch error:", error);
        showPopup("error", "Network Error", "Gagal terhubung ke server.");
    });
});

function showSuccessPopup() {
    const popup = document.getElementById('popup');
    document.getElementById('popup-title').textContent = "Pesanan Berhasil!";
    document.getElementById('popup-message').textContent = "Pesanan anda akan segera diproses! Kami akan mengabari melalui email.";

    popup.classList.add('show');

    document.getElementById('popup-btn').onclick = function () {
        window.location.href = "index.html";
    };
}

function showPopup(type, title, message) {
    const popup = document.getElementById('popup');
    document.getElementById('popup-title').textContent = title;
    document.getElementById('popup-message').textContent = message;

    popup.classList.add('show');

    document.getElementById('popup-btn').onclick = function() {
        popup.classList.remove('show');
    };
}

