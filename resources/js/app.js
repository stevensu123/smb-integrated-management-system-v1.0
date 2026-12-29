import './bootstrap';
import 'laravel-datatables-vite';

import 'datatables.net-bs5/js/dataTables.bootstrap5.min.js';
import 'datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js';
import 'datatables.net-buttons/js/buttons.html5.min.js';
import 'datatables.net-buttons/js/buttons.print.min.js';
import 'datatables.net-buttons/js/buttons.colVis.min.js';

import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';
import 'datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css';


import flasher from '@flasher/flasher';

flasher.success('Notifikasi berhasil!', {
    position: 'bottom-right',
    timeout: 3000
});