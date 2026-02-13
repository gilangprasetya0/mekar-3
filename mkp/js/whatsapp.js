document.addEventListener('DOMContentLoaded', function() {
    const whatsappButton = document.getElementById('whatsapp-button');

    if (whatsappButton) {
        whatsappButton.addEventListener('click', function() {
            const titleEl = document.getElementById('product-title');
            const motorTitle = titleEl ? titleEl.textContent.trim() : '';
            const branchSelectionSelect = document.getElementById('branch-selection');
            
            // Get selected color or type
            const selectedColorBtn = document.querySelector('#color-buttons button.bg-gradient-to-r');
            const selectedTypeBtn = document.querySelector('#tipe-buttons button.bg-gradient-to-r');
            
            let motorSelection = 'Tidak ditentukan';
            if (selectedColorBtn) {
                motorSelection = selectedColorBtn.getAttribute('data-color');
            } else if (selectedTypeBtn) {
                motorSelection = selectedTypeBtn.getAttribute('data-tipe');
            }
            
            const branchSelection = branchSelectionSelect ? branchSelectionSelect.value : 'Tidak ditentukan';

            const branchNumbers = {
                'mekar-bintaro': '6281555301191',
                'mekar-bogor': '6287716160817',
                'mekar-cibinong': '6287816160817',
                'mekar-flagship':'6287716160815'
            };

            const hargaCabang = {
                'mekar-bintaro': window.hargaBintaro || 0,
                'mekar-bogor': window.hargaBogor || 0,
                'mekar-cibinong': window.hargaCibinong || 0,
                'mekar-flagship': window.hargaFlagship || 0
            };

            const phoneNumber = branchNumbers[branchSelection];

            if (phoneNumber) {
                const harga = hargaCabang[branchSelection] || 0;
                const message = `Halo Team Yamaha Mekar, saya tertarik dengan motor ${motorTitle} (${motorSelection}) di cabang ${branchSelection}. Mohon informasi lebih lanjut.`;
                const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
                window.open(whatsappUrl, '_blank');
            } else {
                alert('Nomor WhatsApp untuk cabang ini tidak ditemukan.');
            }
        });
    }
});
