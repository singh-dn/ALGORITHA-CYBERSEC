// Mesh drift preset from the supplied 21st.dev Shader Builder component.
const vertexSource = `
attribute vec2 a_position;

void main() {
    gl_Position = vec4(a_position, 0.0, 1.0);
}
`;

const fragmentSource = `
#ifdef GL_FRAGMENT_PRECISION_HIGH
precision highp float;
#else
precision mediump float;
#endif

uniform vec2 u_resolution;
uniform float u_time;
uniform vec3 u_primary;
uniform vec3 u_secondary;
uniform vec3 u_glow;
uniform vec3 u_soft_glow;

float grainHash(vec2 p) {
    vec3 q = fract(vec3(p.xyx) * 0.1031);
    q += dot(q, q.yzx + 33.33);
    return fract((q.x + q.y) * q.z);
}

float meshWeight(vec2 p, float index) {
    vec2 centre = vec2(
        sin(u_time * (0.21 + index * 0.071) + index * 2.4 + 1453.0),
        cos(u_time * (0.17 + index * 0.093) + index * 1.7)
    ) * 0.569;
    vec2 delta = p - centre;
    return exp(-dot(delta, delta) * 6.0);
}

void main() {
    vec2 p = (gl_FragCoord.xy - 0.5 * u_resolution)
        / min(u_resolution.x, u_resolution.y) * 1.16;

    vec4 weights = vec4(
        meshWeight(p, 0.0) + 0.15,
        meshWeight(p, 1.0),
        meshWeight(p, 2.0),
        meshWeight(p, 3.0)
    );
    vec3 colour = (
        u_primary * weights.x +
        u_secondary * weights.y +
        u_glow * weights.z +
        u_soft_glow * weights.w
    ) / (255.0 * dot(weights, vec4(1.0)));

    colour = (colour - 0.5) * 1.158 + 0.5;
    colour += (grainHash(gl_FragCoord.xy + vec2(24701.0, 45043.0)) - 0.5) * 0.091;
    gl_FragColor = vec4(clamp(colour, 0.0, 1.0), 1.0);
}
`;

function compileShader(gl, type, source) {
    const shader = gl.createShader(type);
    if (!shader) return null;

    gl.shaderSource(shader, source);
    gl.compileShader(shader);
    if (gl.getShaderParameter(shader, gl.COMPILE_STATUS)) return shader;

    gl.deleteShader(shader);
    return null;
}

function meshColour(styles, property, fallback) {
    const hex = styles.getPropertyValue(property).trim();
    if (!/^#[0-9a-f]{6}$/i.test(hex)) return fallback;

    const value = Number.parseInt(hex.slice(1), 16);
    return [value >> 16, (value >> 8) & 255, value & 255];
}

function createMesh(gl, hero) {
    const vertex = compileShader(gl, gl.VERTEX_SHADER, vertexSource);
    const fragment = compileShader(gl, gl.FRAGMENT_SHADER, fragmentSource);
    const program = gl.createProgram();

    if (vertex && fragment && program) {
        gl.attachShader(program, vertex);
        gl.attachShader(program, fragment);
        gl.linkProgram(program);
    }
    gl.deleteShader(vertex);
    gl.deleteShader(fragment);

    if (!program || !gl.getProgramParameter(program, gl.LINK_STATUS)) {
        gl.deleteProgram(program);
        return null;
    }

    const buffer = gl.createBuffer();
    if (!buffer) {
        gl.deleteProgram(program);
        return null;
    }

    gl.useProgram(program);
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    const position = gl.getAttribLocation(program, 'a_position');
    gl.enableVertexAttribArray(position);
    gl.vertexAttribPointer(position, 2, gl.FLOAT, false, 0, 0);

    const styles = getComputedStyle(hero);
    gl.uniform3fv(gl.getUniformLocation(program, 'u_primary'), meshColour(styles, '--rt-mesh-primary', [61, 175, 219]));
    gl.uniform3fv(gl.getUniformLocation(program, 'u_secondary'), meshColour(styles, '--rt-mesh-secondary', [110, 211, 222]));
    gl.uniform3fv(gl.getUniformLocation(program, 'u_glow'), meshColour(styles, '--rt-mesh-glow', [248, 216, 201]));
    gl.uniform3fv(gl.getUniformLocation(program, 'u_soft_glow'), meshColour(styles, '--rt-mesh-glow', [251, 240, 208]));

    return {
        resolution: gl.getUniformLocation(program, 'u_resolution'),
        time: gl.getUniformLocation(program, 'u_time'),
    };
}

function mountMesh(hero, canvas) {
    const gl = canvas.getContext('webgl', { antialias: false, powerPreference: 'low-power' });
    let mesh = gl ? createMesh(gl, hero) : null;

    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    let inView = false;
    let frame = null;
    let previousTime = null;
    let elapsed = 0;
    let needsPaint = true;

    function resize() {
        const width = Math.max(1, canvas.clientWidth);
        const height = Math.max(1, canvas.clientHeight);
        const scale = Math.min(devicePixelRatio || 1, 1.5, Math.sqrt(1500000 / (width * height)));
        canvas.width = Math.max(1, Math.round(width * scale));
        canvas.height = Math.max(1, Math.round(height * scale));
        gl.viewport(0, 0, canvas.width, canvas.height);
        needsPaint = true;
        schedule();
    }

    function schedule() {
        const running = !reducedMotion.matches;
        if (mesh && inView && !document.hidden && (running || needsPaint)) {
            if (frame === null) frame = requestAnimationFrame(draw);
        } else {
            if (frame !== null) cancelAnimationFrame(frame);
            frame = null;
            previousTime = null;
        }
    }

    function draw(now) {
        frame = null;
        if (!needsPaint && previousTime !== null && now - previousTime < 1000 / 30) {
            schedule();
            return;
        }

        if (!reducedMotion.matches && previousTime !== null) {
            elapsed += Math.min(now - previousTime, 100) / 1000;
        }
        previousTime = now;
        needsPaint = false;
        gl.uniform2f(mesh.resolution, canvas.width, canvas.height);
        gl.uniform1f(mesh.time, elapsed * 0.727);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
        schedule();
    }

    function updateMesh() {
        hero.dataset.mesh = mesh ? 'shader' : 'fallback';
        canvas.hidden = !mesh;
        schedule();
    }

    if (gl) {
        const visibility = new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            schedule();
        });
        visibility.observe(hero);

        const size = new ResizeObserver(() => {
            if (mesh) resize();
        });
        size.observe(hero);

        document.addEventListener('visibilitychange', schedule);
        canvas.addEventListener('webglcontextlost', (event) => {
            event.preventDefault();
            mesh = null;
            updateMesh();
        });
        canvas.addEventListener('webglcontextrestored', () => {
            mesh = createMesh(gl, hero);
            updateMesh();
            if (mesh) resize();
        });
    }

    reducedMotion.addEventListener('change', updateMesh);
    updateMesh();
}

const hero = document.querySelector('.rt-editorial__hero');
if (hero) mountMesh(hero, hero.querySelector('.rt-editorial__mesh'));
