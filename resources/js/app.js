import './bootstrap';

import Alpine from 'alpinejs';

import bcrypt from 'bcryptjs';

window.bcrypt = bcrypt;

window.Alpine = Alpine;

Alpine.start();

const storedRandomString = localStorage.getItem('randomString');
console.log(storedRandomString);
