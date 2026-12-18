import test from 'node:test';
import assert from 'node:assert/strict';
import { createPortfolioHandler, resolveCategory } from '../api/user_api.js';

function createMockSupabase() {
    const db = {
        persona: [
            {
                id: 1,
                first_name: 'Thiesha Gwyneth',
                middle_initial: 'M.',
                last_name: 'Bagnaan',
                course: 'Bachelor of Science in Computer Science',
                year: 3,
                school: 'Western Mindanao State University',
                email: 'ae202402491@wmsu.edu.ph',
                linkedin: 'https://www.linkedin.com/in/thiesha-gwyneth-bagnaan-54a409285',
                github: 'https://github.com/Ate-Gwenzie',
                contact_number: '+63-994-753-6828',
                street_name: 'Sunrise Drive, Logoy Grade',
                barangay: 'Talon-Talon',
                city: 'Zamboanga City',
                provincial_address: 'Philippines',
                zip_code: 7000,
                objective: 'Motivated CS student.',
                sex: 'Female',
                profile_picture: 'profile-photo.png'
            }
        ],
        skills: [
            { skill_id: 1, skill_name: 'PHP', proficientcy: 'Intermediate' }
        ],
        projects: [],
        portfolio_references: [],
        competencies: [],
        education: [],
        coursework: [],
        certifications: [],
        databases: [],
        tools: [],
        methods: [],
        technologies: [],
        spoken_languages: [],
        activities: []
    };

    const pkByTable = {
        persona: 'id',
        competencies: 'comp_id',
        education: 'educ_id',
        coursework: 'cw_id',
        certifications: 'cert_id',
        projects: 'proj_id',
        skills: 'skill_id',
        databases: 'data_id',
        tools: 'tools_id',
        methods: 'method_id',
        technologies: 'tech_id',
        spoken_languages: 'lang_id',
        activities: 'act_id',
        portfolio_references: 'ref_id'
    };

    const storageFiles = new Map();
    const calls = { updates: 0, uploads: 0 };

    const client = {
        calls,
        from(table) {
            let filters = [];
            let orderBy = null;
            let limitN = null;
            let action = 'select';
            let payload = null;
            let returnSingle = false;

            const builder = {
                select() { return builder; },
                eq(col, val) { filters.push([col, val]); return builder; },
                order(col, opts) { orderBy = { col, asc: opts?.ascending !== false }; return builder; },
                limit(n) { limitN = n; return builder; },
                insert(row) { action = 'insert'; payload = row; return builder; },
                update(patch) { action = 'update'; payload = patch; return builder; },
                delete() { action = 'delete'; return builder; },
                maybeSingle() { returnSingle = 'maybe'; return execute(); },
                single() { returnSingle = 'single'; return execute(); },
                then(resolve, reject) { return execute().then(resolve, reject); }
            };

            async function execute() {
                const rows = db[table] || [];
                const pk = pkByTable[table];
                const matches = (r) => filters.every(([c, v]) => String(r[c]) === String(v));

                if (action === 'select') {
                    let result = rows.filter(matches).map((r) => ({ ...r }));
                    if (orderBy) {
                        result.sort((a, b) => orderBy.asc ? a[orderBy.col] - b[orderBy.col] : b[orderBy.col] - a[orderBy.col]);
                    }
                    if (limitN !== null) result = result.slice(0, limitN);
                    if (returnSingle === 'maybe') return { data: result[0] || null, error: null };
                    if (returnSingle === 'single') return result[0] ? { data: result[0], error: null } : { data: null, error: { message: 'Not found' } };
                    return { data: result, error: null };
                }

                if (action === 'insert') {
                    const nextId = rows.reduce((m, r) => Math.max(m, Number(r[pk] || 0)), 0) + 1;
                    const created = { [pk]: nextId, ...payload };
                    rows.push(created);
                    return { data: returnSingle ? { ...created } : [{ ...created }], error: null };
                }

                if (action === 'update') {
                    calls.updates += 1;
                    const updated = [];
                    for (let i = 0; i < rows.length; i += 1) {
                        if (matches(rows[i])) {
                            rows[i] = { ...rows[i], ...payload };
                            updated.push({ ...rows[i] });
                        }
                    }
                    return { data: returnSingle ? updated[0] : updated, error: null };
                }

                if (action === 'delete') {
                    db[table] = rows.filter((r) => !matches(r));
                    return { data: null, error: null };
                }
            }

            return builder;
        },
        storage: {
            from() {
                return {
                    async list() {
                        const list = Array.from(storageFiles.entries()).map(([name, info]) => ({ name, updated_at: info.updated_at }));
                        return { data: list, error: null };
                    },
                    async download(name) {
                        const item = storageFiles.get(name);
                        if (!item) return { data: null, error: { message: 'Not found' } };
                        return { data: new Blob([item.buffer]), error: null };
                    },
                    async upload(name, buffer) {
                        calls.uploads += 1;
                        storageFiles.set(name, { buffer: Buffer.from(buffer), updated_at: new Date().toISOString() });
                        return { data: { path: name }, error: null };
                    },
                    async remove(names) {
                        for (const n of names) storageFiles.delete(n);
                        return { data: null, error: null };
                    },
                    getPublicUrl(name) {
                        return { data: { publicUrl: `https://example.supabase.co/storage/v1/object/public/portfolio-assets/${name}` } };
                    }
                };
            }
        }
    };
    return client;
}

test('resolveCategory resolves canonical keys and Postman aliases', () => {
    assert.equal(resolveCategory('Skills'), 'skills');
    assert.equal(resolveCategory('references'), 'portfolio_references');
    assert.equal(resolveCategory('languages'), 'spoken_languages');
    assert.equal(resolveCategory('profile_photo'), 'profile_picture');
    assert.equal(resolveCategory('methodologies'), 'methods');
});

test('GET, POST, PATCH (noop & changed), DELETE category CRUD works with change-only updates', async () => {
    const supabase = createMockSupabase();
    const handle = createPortfolioHandler(() => supabase);

    const getRes = await handle(new Request('https://example.vercel.app/api/user_api'));
    assert.equal(getRes.status, 200);
    const getBody = await getRes.json();
    assert.equal(getBody.profiles.length, 1);
    assert.equal(getBody.skills.length, 1);

    const createRes = await handle(new Request('https://example.vercel.app/api/user_api?category=skills', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ skill_name: 'JavaScript', proficiency: 'intermediate' })
    }));
    assert.equal(createRes.status, 201);
    const created = await createRes.json();
    assert.equal(created.item.proficientcy, 'Intermediate');

    const noopRes = await handle(new Request(`https://example.vercel.app/api/user_api?category=skills&skill_id=${created.item.skill_id}`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ skill_name: 'JavaScript', proficiency: 'Intermediate' })
    }));
    const noopBody = await noopRes.json();
    assert.equal(noopBody.changed, false);
    assert.equal(supabase.calls.updates, 0);

    const patchRes = await handle(new Request(`https://example.vercel.app/api/user_api?category=skills&skill_id=${created.item.skill_id}`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ proficiency: 'experienced' })
    }));
    const patchBody = await patchRes.json();
    assert.equal(patchBody.changed, true);
    assert.deepEqual(patchBody.changed_fields, ['proficientcy']);
    assert.equal(supabase.calls.updates, 1);

    const delRes = await handle(new Request(`https://example.vercel.app/api/user_api?category=skills&skill_id=${created.item.skill_id}`, {
        method: 'DELETE'
    }));
    assert.equal(delRes.status, 200);
    const delBody = await delRes.json();
    assert.equal(delBody.items.length, 1);
});

test('POST form-data photo upload deduplicates identical images via SHA-256', async () => {
    const supabase = createMockSupabase();
    const handle = createPortfolioHandler(() => supabase);

    const pngHeader = Buffer.from([0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a, 0x00, 0x00, 0x00, 0x0d]);
    const form1 = new FormData();
    form1.append('profile_photo', new File([pngHeader], 'avatar.png', { type: 'image/png' }));

    const upload1 = await handle(new Request('https://example.vercel.app/api/user_api?category=profile_picture', {
        method: 'POST',
        body: form1
    }));
    assert.equal(upload1.status, 200);
    const body1 = await upload1.json();
    assert.equal(body1.photo_changed, true);
    assert.equal(supabase.calls.uploads, 1);

    const form2 = new FormData();
    form2.append('profile_photo', new File([pngHeader], 'avatar.png', { type: 'image/png' }));
    const upload2 = await handle(new Request('https://example.vercel.app/api/user_api?category=profile_picture', {
        method: 'POST',
        body: form2
    }));
    assert.equal(upload2.status, 200);
    const body2 = await upload2.json();
    assert.equal(body2.photo_changed, false);
    assert.equal(body2.changed, false);
    assert.equal(supabase.calls.uploads, 1);
});

test('Optional PORTFOLIO_ADMIN_TOKEN protects write requests while leaving GET public', async () => {
    const prev = process.env.PORTFOLIO_ADMIN_TOKEN;
    process.env.PORTFOLIO_ADMIN_TOKEN = 'secret-test-token';
    try {
        const supabase = createMockSupabase();
        const handle = createPortfolioHandler(() => supabase);

        const getRes = await handle(new Request('https://example.vercel.app/api/user_api'));
        assert.equal(getRes.status, 200);

        const unauthRes = await handle(new Request('https://example.vercel.app/api/user_api?category=tools', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ tools_name: 'Docker' })
        }));
        assert.equal(unauthRes.status, 401);

        const authRes = await handle(new Request('https://example.vercel.app/api/user_api?category=tools', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Authorization: 'Bearer secret-test-token'
            },
            body: JSON.stringify({ tools_name: 'Docker' })
        }));
        assert.equal(authRes.status, 201);
    } finally {
        if (prev === undefined) delete process.env.PORTFOLIO_ADMIN_TOKEN;
        else process.env.PORTFOLIO_ADMIN_TOKEN = prev;
    }
});
