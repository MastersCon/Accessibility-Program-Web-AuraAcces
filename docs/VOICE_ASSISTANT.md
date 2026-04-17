# Asistente de Voz Inteligente (The Spell Feature)

El Asistente de Voz de AuraAccess es una herramienta avanzada diseñada específicamente para usuarios con discapacidad visual o dificultades cognitivas, permitiéndoles "escuchar" la interfaz web.

## 🎙️ Cómo funciona
Utiliza el **Web Speech API** nativo del navegador para narrar los elementos interactivos del sitio. A diferencia de un lector de pantalla tradicional (Screen Reader), este asistente es liviano y se activa específicamente bajo demanda del usuario mediante clics.

### Características Clave:
1. **Detección de Etiquetas (Labels)**: Si un campo de texto tiene una etiqueta asociada (`<label for="...">`), el asistente la leerá antes que el valor del campo.
2. **Naración de Sugerencias (Placeholders)**: Ayuda al usuario a entender qué debe escribir leyendo el placeholder del input.
3. **Retroalimentación Visual (Anillo de Foco)**: Para usuarios con baja visión que aún mantienen algo de percepción visual, el sistema dibuja un anillo azul brillante alrededor del elemento mientras lo narra. Esto vincula el sonido con la posición espacial en la pantalla.

## 🛠️ Detalles Técnicos
La lógica reside en la función `announceElement(e)` dentro de `aura-access.js`. 

### Prioridad de Lectura:
1. `aria-label`: Si existe, tiene la máxima prioridad.
2. `label + placeholder`: Para inputs y campos de formulario.
3. `innerText`: Para botones y enlaces de texto.
4. `alt`: Para imágenes que actúan como enlaces.

## ♿ Beneficio para el Usuario
- **Navegación Intuitiva**: Reduce la carga cognitiva al confirmar vocalmente cada acción.
- **Independencia**: Permite a usuarios con visibilidad reducida completar procesos complejos (como registros) sin asistencia externa.

---
Una innovación de accesibilidad por **ArcadigHub**.
