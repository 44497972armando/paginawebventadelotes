const fs = require('fs');
const path = require('path');
const dir = 'c:\\Users\\User\\Herd\\primer\\resources\\views';

const newMenu = `  <div class="nav-menu">
    <a href="/ejemplo" class="nav-item">📊 Dashboard</a>
    <a href="/lotes" class="nav-item">🗺️ Agregar lotes e imagenes</a>
  </div>`;

const files = fs.readdirSync(dir).filter(f => f.endsWith('.blade.php') && f !== 'app.blade.php' && f !== 'ingreso.blade.php' && f !== 'recuperar.blade.php');

files.forEach(f => {
    let p = path.join(dir, f);
    let content = fs.readFileSync(p, 'utf8');
    if (content.includes('<div class="nav-menu">')) {
        content = content.replace(/<div class="nav-menu">[\s\S]*?<\/div>/, newMenu);
        
        // Simple active state injection
        let slug = f === 'ejemplo.blade.php' ? '/ejemplo' : '/' + f.replace('.blade.php', '');
        // Only precise matches to avoid replacing /lotes when on /lote-nuevo
        // Actually, let's not worry about the 'active' class on old files right now, it's just CSS.
        // It's better to have a uniform menu than broken navigation.
        
        fs.writeFileSync(p, content);
    }
});

console.log("Menús actualizados correctamente en " + files.length + " archivos.");
