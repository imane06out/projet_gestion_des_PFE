<?php
declare(strict_types=1);

//configuration de la connexion a la base de donnees ET DETERMINATION DE LA DUREES DE session et de cookie;
const DB_HOST = 'localhost';
const DB_NAME = 'lsi_pfe_db';
const DB_USER = 'root';
const DB_PASS = '';
const SESSION_TIMEOUT = 900; // 15 min d'inactivite
const REMEMBER_DURATION = 7 * 24 * 60 * 60;//7 jours si l'utilisateur choisis remember me pour que le server lui souvient durant 7 jours 
const PREFERENCE_DURATION = 30 *  24 * 60 * 60;// 30 jours que l'app sevient les preferences choisis par l'utilisateur