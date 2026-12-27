<?php
/* Angaben fuer den Healthcheck (bin/healthcheck, gesund.php). */
return array(
    'name' => 'Einspeisebremse',
    'bibliothek' => 'html/eb_lib.php',
    'lage' => 'eb_gesund_lage',
    'takt' => array('cron.01min'),
    'konfig' => array('einspeisebremse.json' => '.backup.json'),
);
