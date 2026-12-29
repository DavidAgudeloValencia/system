# Sistema de Diseño e Identidad Visual: lab. / X-LAB

## 1. Concepto Estético
Estilo **Industrial Techwear / Minimalismo Brutalista**. Combina fondos neutros de galería, tipografía técnica de alto contraste, un único acento de color de alta visibilidad (naranja/rojo señalización) y composiciones asimétricas con superposición de elementos (cut-out de sujeto sobre bloque geométrico).

---

## 2. Paleta de Colores

| Token | Nombre | HEX (aprox.) | Uso |
| :--- | :--- | :--- | :--- |
| `--bg-canvas` | Gris Laboratorio | `#E6E6E6` | Fondo principal de la interfaz / tarjeta. |
| `--accent-primary` | Naranja Señalización | `#FA4A28` | Bloque rectangular horizontal de fondo (capa media) e icono de flecha en el CTA. |
| `--ink-primary` | Negro Carbón | `#111111` | Tipografía principal (`lab.`, `001`, menú), fondo del botón CTA y texto vertical. |
| `--ink-secondary` | Gris Técnico | `#4A4A4A` | Micro-textos descriptivos (`X/LABS`, párrafos informativos). |
| `--bg-presentation` | Gris Degradado | `#9E9E9E` → `#666666` | Fondo exterior de presentación (mockup). |

---

## 3. Tipografía

* **Display Principal (`lab.`):** Sans-serif geométrica/neo-grotesca limpia y redondeada en terminaciones (sugerencia: *Space Grotesk*, *Plus Jakarta Sans* o *Syne* en peso Medium/SemiBold). Tamaño muy grande, minúsculas obligatorias, punto final incluido.
* **Display Numérico (`001`):** Sans-serif condensada y extra gruesa (sugerencia: *Anton*, *Oswald* o *Bebas Neue* en peso Bold/Black). Rotada **$90^\circ$ en sentido horario** (lectura vertical descendente).
* **Navegación y Etiquetas:** Sans-serif geométrica limpia (sugerencia: *Inter* o *Space Grotesk* en peso Bold/SemiBold). Todo en **MAYÚSCULAS**, tracking amplio (`0.08em` - `0.15em`), tamaño muy pequeño (`10px` - `12px`).
* **Micro-copy Técnico:** Misma fuente de navegación, tamaño mínimo (`7px` - `8px`), interlineado ajustado, alineado a la izquierda en dos columnas paralelas.

---

## 4. Estructura y Layout (Grid)

Contenedor principal horizontal (proporción aproximada `16:9` o `16:10`) con esquinas ligeramente redondeadas (`border-radius: 6px` - `8px`) y sombra difusa exterior.

### A. Barra de Navegación Superior (Header)
Distribuye los elementos en una sola línea horizontal con amplio espacio en blanco:
* **Izquierda:** `+1` (símbolo/contador en peso regular/bold) + enlace `PROJECTS`.
* **Centro-Derecha:** `AW19`, `SHOP`, `NEW ARRIVALS` (acompañado de un pequeño triángulo invertido `▾` indicando menú desplegable).
* **Extremo Derecho:** Icono de tres puntos horizontales (`•••`).

### B. Área Hero (Cuerpo Principal)
Distribución asimétrica dividida visualmente en 2 columnas:
* **Columna Izquierda (35% aprox.):**
  * **Centro vertical:** Palabra `lab.` en gran escala.
  * **Inferior izquierda:** Número `001` rotado $90^\circ$.
* **Columna Derecha / Centro (65% aprox.):**
  * **Superior:** Dos bloques pequeños de micro-texto técnico (`X/LABS` + 3 líneas breves de texto descriptivo).
  * **Capa Media (Fondo):** Gran bloque rectangular sólido en color `--accent-primary` (`#FA4A28`), alineado desde el tercio inferior hasta el borde derecho del lienzo.
  * **Esquina Inferior Izquierda del Bloque Naranja:** Botón cuadrado negro (`#111111`) con una flecha apuntando a la derecha (`→`) en color naranja (`#FA4A28`).
  * **Capa Superior (Foreground):** Fotografía recortada (sin fondo) de un modelo con estética techwear (gorro tipo *bucket hat* oscuro, mascarilla negra técnica, chaqueta utilitaria con múltiples bolsillos). El sujeto se superpone por encima del bloque naranja y rompe su límite superior.
  * **Extremo Derecho Vertical:** Bloque de texto rotado $90^\circ$ en sentido horario con el texto:
    `X-LAB`
    `MATERIALS OF`
    `CREATION 2019`

---

## 5. Prompt Guía Paso a Paso (Para IA o Desarrollo)

Copia y pega este prompt para generar exactamente este diseño en código o herramientas de generación visual:

```text
Crea una landing page hero minimalista de estilo industrial techwear idéntica en composición, colores y proporciones a la marca X-LAB.

1. CONTENEDOR Y FONDO:
- Lienzo rectangular horizontal (16:9) con esquinas ligeramente redondeadas (6px) y fondo gris claro mate (#E6E6E6).

2. BARRA DE NAVEGACIÓN (HEADER):
- Una sola fila superior minimalista con tipografía sans-serif en mayúsculas, tamaño pequeño (10px-12px) y tracking amplio:
  - Izquierda: "+1" seguido de espacio y "PROJECTS".
  - Derecha: "AW19", "SHOP", "NEW ARRIVALS ▾" (con triángulo desplegable) y un icono de tres puntos horizontales "•••" en el borde derecho.

3. COLUMNA IZQUIERDA:
- En el centro-izquierda, texto gigante "lab." en minúsculas con fuente geométrica limpia en negro (#111111).
- En la esquina inferior izquierda, el número "001" en fuente condensada ultra-bold negra, rotado 90 grados en sentido horario.

4. ZONA CENTRAL Y DERECHA (CAPAS Y SUPERPOSICIÓN):
- Parte superior central: Dos pequeñas columnas de micro-texto técnico en gris oscuro (#4A4A4A) con el título "X/LABS" seguido de líneas muy pequeñas de texto descriptivo.
- Capa media: Un gran rectángulo horizontal de color naranja rojizo vibrante (#FA4A28) que nace desde el centro-bajo y se extiende hasta el borde derecho del lienzo.
- Dentro de la esquina inferior izquierda del rectángulo naranja: Un botón cuadrado pequeño de fondo negro (#111111) con una flecha derecha (→) de color naranja (#FA4A28).
- Capa superior (sobrepuesta al bloque naranja): Una imagen PNG sin fondo de un modelo de estética techwear (sombrero bucket hat gris/negro, mascarilla negra técnica y chaqueta utilitaria oscura con bolsillos) centrado en la mitad derecha y sobresaliendo por encima del bloque naranja.
- Margen derecho (tercio superior): Texto vertical rotado 90 grados en sentido horario que dice en tres líneas:
  "X-LAB"
  "MATERIALS OF"
  "CREATION 2019"

5. REGLAS VISUALES:
- Cero bordes innecesarios, sombras internas o degradados dentro de la tarjeta.
- Contraste extremo entre el fondo gris claro, la tipografía negra y el bloque naranja.
- Mantener abundante espacio negativo en el lado izquierdo.
```