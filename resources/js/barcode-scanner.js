document.addEventListener('DOMContentLoaded', function() {
    let barcode = '';
    let reading = false;
    
    document.addEventListener('keypress', function(e) {
        // Ignore si c'est une touche spéciale ou si on est déjà en train de lire
        if (e.keyCode < 48 || e.keyCode > 57 || reading) return;
        
        reading = true;
        barcode += e.key;
        
        // Détecte la fin de la lecture (temps entre les touches)
        setTimeout(function() {
            reading = false;
            
            // Un code-barres EAN-13 a 13 chiffres
            if (barcode.length >= 12) {
                document.getElementById('barcodeScanner').value = barcode;
                document.getElementById('barcodeScanner').dispatchEvent(new Event('change'));
                barcode = '';
            }
        }, 100);
    });
});