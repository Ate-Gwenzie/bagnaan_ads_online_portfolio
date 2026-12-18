import { createClient } from '@supabase/supabase-js';
import { createHash } from 'node:crypto';

const CORS_HEADERS = {
    'Access-Control-Allow-Origin': '*',
    'Access-Control-Allow-Methods': 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
    'Access-Control-Allow-Headers': 'Content-Type, Authorization, X-HTTP-Method-Override, X-Admin-Token'
};

const PERSONA_FIELDS = [
    'first_name', 'middle_initial', 'last_name', 'course', 'year', 'school',
    'email', 'linkedin', 'github', 'contact_number', 'street_name', 'barangay',
    'city', 'provincial_address', 'zip_code', 'objective', 'sex', 'profile_picture'
];

const PERSONA_CATEGORIES = {
    personal: [
        'first_name', 'middle_initial', 'last_name', 'course', 'year', 'school',
        'email', 'linkedin', 'github', 'contact_number', 'street_name', 'barangay',
        'city', 'provincial_address', 'zip_code', 'sex'
    ],
    objective: ['objective'],
    profile_picture: ['profile_picture']
};

export const TABLE_CATEGORIES = {
    competencies: {
        table: 'competencies',
        pk: 'comp_id',
        fields: ['group_name', 'items'],
        required: ['group_name', 'items'],
        intFields: [],
        aliases: { category: 'group_name', name: 'group_name', values: 'items' }
    },
    education: {
        table: 'education',
        pk: 'educ_id',
        fields: ['course', 'school', 'year_start', 'year_end', 'type'],
        required: ['school', 'year_start', 'year_end', 'type'],
        intFields: ['year_start', 'year_end'],
        aliases: {}
    },
    coursework: {
        table: 'coursework',
        pk: 'cw_id',
        fields: ['coursework_name'],
        required: ['coursework_name'],
        intFields: [],
        aliases: { name: 'coursework_name', title: 'coursework_name' }
    },
    certifications: {
        table: 'certifications',
        pk: 'cert_id',
        fields: ['cert_title', 'issuer', 'year'],
        required: ['cert_title', 'issuer', 'year'],
        intFields: ['year'],
        aliases: { title: 'cert_title', name: 'cert_title' }
    },
    projects: {
        table: 'projects',
        pk: 'proj_id',
        fields: ['project_name', 'year_started', 'year_ended', 'description', 'achievement'],
        required: ['project_name', 'year_started', 'year_ended', 'description'],
        intFields: ['year_started', 'year_ended'],
        aliases: { name: 'project_name', year_start: 'year_started', year_end: 'year_ended' }
    },
    skills: {
        table: 'skills',
        pk: 'skill_id',
        fields: ['skill_name', 'proficientcy'],
        required: ['skill_name', 'proficientcy'],
        intFields: [],
        aliases: { proficiency: 'proficientcy', name: 'skill_name' }
    },
    databases: {
        table: 'databases',
        pk: 'data_id',
        fields: ['data_name'],
        required: ['data_name'],
        intFields: [],
        aliases: { name: 'data_name', database_name: 'data_name' }
    },
    tools: {
        table: 'tools',
        pk: 'tools_id',
        fields: ['tools_name'],
        required: ['tools_name'],
        intFields: [],
        aliases: { tool_name: 'tools_name', name: 'tools_name' }
    },
    methods: {
        table: 'methods',
        pk: 'method_id',
        fields: ['method_name'],
        required: ['method_name'],
        intFields: [],
        aliases: { methodology: 'method_name', name: 'method_name' }
    },
    technologies: {
        table: 'technologies',
        pk: 'tech_id',
        fields: ['tech_name'],
        required: ['tech_name'],
        intFields: [],
        aliases: { technology_name: 'tech_name', name: 'tech_name' }
    },
    spoken_languages: {
        table: 'spoken_languages',
        pk: 'lang_id',
        fields: ['language_name', 'proficiency'],
        required: ['language_name', 'proficiency'],
        intFields: [],
        aliases: { language: 'language_name', name: 'language_name', level: 'proficiency' }
    },
    activities: {
        table: 'activities',
        pk: 'act_id',
        fields: ['act_name', 'position', 'year', 'description'],
        required: ['act_name', 'position', 'year', 'description'],
        intFields: ['year'],
        aliases: { activity_name: 'act_name', name: 'act_name' }
    },
    portfolio_references: {
        table: 'portfolio_references',
        pk: 'ref_id',
        fields: ['name', 'position', 'institution', 'email', 'contact_number'],
        required: ['name', 'position', 'institution'],
        intFields: [],
        aliases: { role: 'position', school: 'institution', phone: 'contact_number' }
    }
};

const CATEGORY_ALIASES = {
    personal_information: 'personal',
    personal_info: 'personal',
    professional_objective: 'objective',
    profile_photo: 'profile_picture',
    photo: 'profile_picture',
    project: 'projects',
    academic_projects: 'projects',
    technical_projects: 'projects',
    skill: 'skills',
    database: 'databases',
    tool: 'tools',
    method: 'methods',
    methodologies: 'methods',
    methodology: 'methods',
    technology: 'technologies',
    tech: 'technologies',
    activity: 'activities',
    leadership: 'activities',
    leadership_activities: 'activities',
    leadership_and_activities: 'activities',
    extracurricular: 'activities',
    relevant_coursework: 'coursework',
    certification: 'certifications',
    certifications_training: 'certifications',
    core_competencies: 'competencies',
    competency: 'competencies',
    languages: 'spoken_languages',
    language: 'spoken_languages',
    references: 'portfolio_references',
    reference: 'portfolio_references'
};

const ALLOWED_IMAGE_TYPES = {
    'image/jpeg': 'jpg',
    'image/jpg': 'jpg',
    'image/png': 'png',
    'image/gif': 'gif',
    'image/webp': 'webp'
};

class HttpError extends Error {
    constructor(statusCode, message) {
        super(message);
        this.statusCode = statusCode;
    }
}

function jsonResponse(status, payload, statusCode = 200) {
    return new Response(JSON.stringify({ status, ...payload }), {
        status: statusCode,
        headers: {
            'Content-Type': 'application/json',
            ...CORS_HEADERS
        }
    });
}

export function resolveCategory(category) {
    if (category === null || category === undefined || category === '') return null;
    const normalized = String(category)
        .trim()
        .toLowerCase()
        .replace(/[\s-&]+/g, (ch) => (ch === '&' ? '_and_' : '_'))
        .replace(/_+/g, '_');
    if (PERSONA_CATEGORIES[normalized] || TABLE_CATEGORIES[normalized]) return normalized;
    return CATEGORY_ALIASES[normalized] || null;
}

function detectImageExtension(buffer, mimeType = '') {
    const normalizedMime = String(mimeType).toLowerCase().split(';')[0].trim();
    if (buffer.length >= 3 && buffer[0] === 0xff && buffer[1] === 0xd8 && buffer[2] === 0xff) return 'jpg';
    if (buffer.length >= 8 && buffer[0] === 0x89 && buffer[1] === 0x50 && buffer[2] === 0x4e && buffer[3] === 0x47) return 'png';
    if (buffer.length >= 6 && buffer.subarray(0, 4).toString('ascii') === 'GIF8') return 'gif';
    if (buffer.length >= 12 && buffer.subarray(0, 4).toString('ascii') === 'RIFF' && buffer.subarray(8, 12).toString('ascii') === 'WEBP') return 'webp';
    return ALLOWED_IMAGE_TYPES[normalizedMime] || null;
}

function normalizePersonaValue(column, value) {
    if (value === null || value === undefined) return column === 'profile_picture' ? null : '';
    const trimmed = String(value).trim();
    if (column === 'sex' && trimmed !== '') {
        const lower = trimmed.toLowerCase();
        if (lower === 'male') return 'Male';
        if (lower === 'female') return 'Female';
        throw new HttpError(422, 'Gender must be Male or Female.');
    }
    if (column === 'year' || column === 'zip_code') {
        if (trimmed === '') return 0;
        const parsed = Number.parseInt(trimmed, 10);
        if (Number.isNaN(parsed)) throw new HttpError(422, `Field '${column}' must be a valid integer.`);
        return parsed;
    }
    if (column === 'profile_picture' && trimmed === '') return null;
    return trimmed;
}

function normalizePersonaRow(row) {
    if (!row) return null;
    const normalized = { ...row };
    for (const field of PERSONA_FIELDS) {
        if (normalized[field] === null || normalized[field] === undefined) {
            normalized[field] = '';
        }
    }
    return normalized;
}

function normalizeCategoryValue(categoryKey, field, value) {
    const config = TABLE_CATEGORIES[categoryKey];
    const trimmed = String(value ?? '').trim();

    if (config.intFields.includes(field)) {
        if (trimmed === '') return 0;
        const parsed = Number.parseInt(trimmed, 10);
        if (Number.isNaN(parsed)) throw new HttpError(422, `Field '${field}' must be a valid year.`);
        return parsed;
    }

    if (categoryKey === 'skills' && field === 'proficientcy') {
        const map = { beginner: 'beginner', intermediate: 'Intermediate', experienced: 'experienced' };
        const mapped = map[trimmed.toLowerCase()];
        if (!mapped) throw new HttpError(422, 'Proficiency must be beginner, Intermediate, or experienced.');
        return mapped;
    }

    if (categoryKey === 'education' && field === 'type') {
        const allowed = ['primary', 'secondary', 'senior', 'tertiary'];
        const lower = trimmed.toLowerCase();
        if (!allowed.includes(lower)) throw new HttpError(422, 'Education type must be primary, secondary, senior, or tertiary.');
        return lower;
    }

    if (categoryKey === 'education' && field === 'course' && trimmed === '') {
        return null;
    }

    return trimmed;
}

function extractCategoryInput(categoryKey, rawInput) {
    const config = TABLE_CATEGORIES[categoryKey];
    const input = { ...rawInput };
    for (const [alias, target] of Object.entries(config.aliases)) {
        if (Object.hasOwn(input, alias) && !Object.hasOwn(input, target)) {
            input[target] = input[alias];
        }
    }
    const extracted = {};
    for (const field of config.fields) {
        if (Object.hasOwn(input, field)) {
            extracted[field] = normalizeCategoryValue(categoryKey, field, input[field]);
        }
    }
    return extracted;
}

function extractPersonaInput(data, allowedFields = null) {
    const fields = allowedFields || PERSONA_FIELDS;
    const out = {};
    for (const field of fields) {
        if (field === 'profile_picture') continue;
        if (Object.hasOwn(data, field)) {
            out[field] = String(data[field] ?? '').trim();
        }
    }
    return out;
}

function resolveItemId(categoryKey, query, body) {
    const pk = TABLE_CATEGORIES[categoryKey].pk;
    const candidates = [query[pk], query.item_id, query.id, body[pk], body.item_id, body.id];
    return candidates.find((c) => c !== undefined && c !== null && c !== '') ?? null;
}

async function parseRequest(request) {
    const url = new URL(request.url);
    const query = Object.fromEntries(url.searchParams.entries());
    const contentType = (request.headers.get('content-type') || '').toLowerCase();
    let body = {};
    let photoFile = null;

    if (request.method !== 'GET' && request.method !== 'HEAD' && request.method !== 'OPTIONS') {
        if (contentType.includes('multipart/form-data')) {
            const form = await request.formData();
            for (const [key, value] of form.entries()) {
                if (typeof value === 'object' && value !== null && typeof value.arrayBuffer === 'function') {
                    if (['profile_photo', 'profile_picture', 'photo'].includes(key) && value.size > 0) {
                        photoFile = value;
                    }
                } else {
                    body[key] = value;
                }
            }
        } else {
            const raw = await request.text();
            if (raw && raw.trim() !== '') {
                if (contentType.includes('application/x-www-form-urlencoded')) {
                    body = Object.fromEntries(new URLSearchParams(raw).entries());
                } else {
                    try {
                        const parsed = JSON.parse(raw);
                        if (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) {
                            body = parsed;
                        }
                    } catch {
                        body = Object.fromEntries(new URLSearchParams(raw).entries());
                    }
                }
            }
        }
    }

    let method = request.method.toUpperCase();
    if (method === 'POST') {
        const override = request.headers.get('x-http-method-override') || body._method || query._method;
        if (override && ['PUT', 'PATCH', 'DELETE'].includes(String(override).trim().toUpperCase())) {
            method = String(override).trim().toUpperCase();
        }
    }

    return { method, query, body, photoFile };
}

async function authorizeWrite(request, supabase) {
    const adminToken = process.env.PORTFOLIO_ADMIN_TOKEN;
    const requireAuth = process.env.REQUIRE_SUPABASE_AUTH === 'true';
    if (!adminToken && !requireAuth) return;

    const authHeader = request.headers.get('authorization') || '';
    const bearer = authHeader.startsWith('Bearer ') ? authHeader.slice(7).trim() : '';
    const headerToken = request.headers.get('x-admin-token') || '';
    const token = bearer || headerToken;

    if (!token) {
        throw new HttpError(401, 'Missing authorization token.');
    }
    if (adminToken && token === adminToken) {
        return;
    }
    if (requireAuth) {
        const { data, error } = await supabase.auth.getUser(token);
        if (error || !data?.user) {
            throw new HttpError(401, 'Invalid or expired Supabase auth token.');
        }
        return;
    }
    throw new HttpError(401, 'Unauthorized.');
}

function getBucketName() {
    return process.env.SUPABASE_STORAGE_BUCKET || 'portfolio-assets';
}

async function resolveCurrentPhotoUrl(supabase, profile) {
    const stored = profile?.profile_picture;
    if (stored && /^https?:\/\//i.test(stored)) return stored;

    const bucket = getBucketName();
    try {
        const { data: files } = await supabase.storage.from(bucket).list('', { limit: 20 });
        const photoFiles = (files || []).filter((f) => /^profile-photo\.(jpg|jpeg|png|gif|webp)$/i.test(f.name));
        if (photoFiles.length > 0) {
            photoFiles.sort((a, b) => new Date(b.updated_at || 0) - new Date(a.updated_at || 0));
            const preferred = stored && photoFiles.find((f) => f.name === stored) ? stored : photoFiles[0].name;
            const { data } = supabase.storage.from(bucket).getPublicUrl(preferred);
            const version = photoFiles.find((f) => f.name === preferred)?.updated_at;
            const suffix = version ? `?updated=${new Date(version).getTime()}` : '';
            return `${data.publicUrl}${suffix}`;
        }
    } catch {
    }

    return stored ? `/${stored}` : '/profile-photo.png';
}

async function savePhotoIfChanged(supabase, photoFile, existingProfile) {
    if (!photoFile) {
        return { changed: false, filename: null, photo: await resolveCurrentPhotoUrl(supabase, existingProfile) };
    }
    if (photoFile.size > 5 * 1024 * 1024) {
        throw new HttpError(400, 'The profile photo must be smaller than 5 MB.');
    }

    const buffer = Buffer.from(await photoFile.arrayBuffer());
    const ext = detectImageExtension(buffer, photoFile.type);
    if (!ext) {
        throw new HttpError(400, 'Use a JPG, PNG, GIF, or WebP image.');
    }

    const bucket = getBucketName();
    const uploadedHash = createHash('sha256').update(buffer).digest('hex');

    try {
        const { data: files } = await supabase.storage.from(bucket).list('', { limit: 20 });
        const existingPhotos = (files || []).filter((f) => /^profile-photo\.(jpg|jpeg|png|gif|webp)$/i.test(f.name));
        if (existingPhotos.length > 0) {
            existingPhotos.sort((a, b) => new Date(b.updated_at || 0) - new Date(a.updated_at || 0));
            const currentName = existingProfile?.profile_picture && existingPhotos.some((f) => f.name === existingProfile.profile_picture)
                ? existingProfile.profile_picture
                : existingPhotos[0].name;
            const { data: existingBlob } = await supabase.storage.from(bucket).download(currentName);
            if (existingBlob) {
                const existingBuf = Buffer.from(await existingBlob.arrayBuffer());
                const existingHash = createHash('sha256').update(existingBuf).digest('hex');
                if (existingHash === uploadedHash) {
                    return {
                        changed: false,
                        filename: currentName,
                        photo: await resolveCurrentPhotoUrl(supabase, existingProfile)
                    };
                }
            }
        }
    } catch {
    }

    const photoName = `profile-photo.${ext}`;
    const mimeByExt = { jpg: 'image/jpeg', png: 'image/png', gif: 'image/gif', webp: 'image/webp' };
    const { error: uploadErr } = await supabase.storage.from(bucket).upload(photoName, buffer, {
        contentType: mimeByExt[ext],
        upsert: true
    });
    if (uploadErr) {
        throw new HttpError(500, `The profile photo could not be saved: ${uploadErr.message}`);
    }

    try {
        const { data: files } = await supabase.storage.from(bucket).list('', { limit: 20 });
        const stale = (files || [])
            .map((f) => f.name)
            .filter((name) => /^profile-photo\.(jpg|jpeg|png|gif|webp)$/i.test(name) && name !== photoName);
        if (stale.length > 0) {
            await supabase.storage.from(bucket).remove(stale);
        }
    } catch {
    }

    const { data: urlData } = supabase.storage.from(bucket).getPublicUrl(photoName);
    return {
        changed: true,
        filename: photoName,
        photo: `${urlData.publicUrl}?updated=${Date.now()}`
    };
}

async function fetchTableItems(supabase, categoryKey) {
    const { table, pk } = TABLE_CATEGORIES[categoryKey];
    const { data, error } = await supabase.from(table).select('*').order(pk, { ascending: true });
    if (error) throw new HttpError(500, error.message);
    return data || [];
}

async function handleTableCategory(supabase, method, categoryKey, query, body) {
    const config = TABLE_CATEGORIES[categoryKey];
    const itemId = resolveItemId(categoryKey, query, body);
    const action = String(body.action || '').trim().toLowerCase();

    if (method === 'DELETE' || (method === 'POST' && action === 'delete')) {
        if (itemId === null) throw new HttpError(422, `An item ID is required to delete from ${categoryKey}.`);
        const { data: existing, error: fetchErr } = await supabase
            .from(config.table)
            .select('*')
            .eq(config.pk, itemId)
            .maybeSingle();
        if (fetchErr) throw new HttpError(500, fetchErr.message);
        if (!existing) throw new HttpError(404, 'Item not found.');

        const { error: delErr } = await supabase.from(config.table).delete().eq(config.pk, itemId);
        if (delErr) throw new HttpError(500, delErr.message);

        return jsonResponse('success', {
            message: `${categoryKey.charAt(0).toUpperCase() + categoryKey.slice(1)} item deleted.`,
            changed: true,
            category: categoryKey,
            items: await fetchTableItems(supabase, categoryKey)
        });
    }

    if (itemId !== null) {
        const { data: existing, error: fetchErr } = await supabase
            .from(config.table)
            .select('*')
            .eq(config.pk, itemId)
            .maybeSingle();
        if (fetchErr) throw new HttpError(500, fetchErr.message);
        if (!existing) throw new HttpError(404, 'Item not found.');

        const incoming = extractCategoryInput(categoryKey, body);
        const changed = {};
        for (const [field, nextVal] of Object.entries(incoming)) {
            const currRaw = existing[field];
            const currVal = currRaw === null && categoryKey === 'education' && field === 'course'
                ? null
                : normalizeCategoryValue(categoryKey, field, currRaw);
            if (currVal !== nextVal) {
                if (config.required.includes(field) && (nextVal === '' || nextVal === null)) {
                    throw new HttpError(422, `Field '${field}' cannot be empty.`);
                }
                if (config.intFields.includes(field) && Number(nextVal) <= 0) {
                    throw new HttpError(422, `Field '${field}' must be a valid year.`);
                }
                changed[field] = nextVal;
            }
        }

        const changedFields = Object.keys(changed);
        let updatedItem = existing;
        if (changedFields.length > 0) {
            const { data: updated, error: updErr } = await supabase
                .from(config.table)
                .update(changed)
                .eq(config.pk, itemId)
                .select()
                .single();
            if (updErr) throw new HttpError(500, updErr.message);
            updatedItem = updated;
        }

        return jsonResponse('success', {
            message: changedFields.length > 0
                ? `${categoryKey.charAt(0).toUpperCase() + categoryKey.slice(1)} updated.`
                : 'No changes detected.',
            changed: changedFields.length > 0,
            changed_fields: changedFields,
            category: categoryKey,
            item: updatedItem,
            items: await fetchTableItems(supabase, categoryKey)
        });
    }

    if (method === 'PUT' || method === 'PATCH') {
        throw new HttpError(422, `An item ID is required to update ${categoryKey}.`);
    }

    const incoming = extractCategoryInput(categoryKey, body);
    for (const reqField of config.required) {
        if (!Object.hasOwn(incoming, reqField) || incoming[reqField] === '' || incoming[reqField] === null) {
            throw new HttpError(422, `Field '${reqField}' is required for ${categoryKey}.`);
        }
        if (config.intFields.includes(reqField) && Number(incoming[reqField]) <= 0) {
            throw new HttpError(422, `Field '${reqField}' must be a valid year.`);
        }
    }

    const rowToInsert = {};
    for (const field of config.fields) {
        rowToInsert[field] = Object.hasOwn(incoming, field)
            ? incoming[field]
            : (categoryKey === 'education' && field === 'course' ? null : '');
    }

    const { data: created, error: insErr } = await supabase
        .from(config.table)
        .insert(rowToInsert)
        .select()
        .single();
    if (insErr) throw new HttpError(500, insErr.message);

    return jsonResponse('success', {
        message: `${categoryKey.charAt(0).toUpperCase() + categoryKey.slice(1)} item added.`,
        changed: true,
        category: categoryKey,
        item: created,
        items: await fetchTableItems(supabase, categoryKey)
    }, 201);
}

async function handlePersonaUpdate(supabase, existing, incomingFields, categoryKey, photoFile) {
    const changed = {};
    for (const [field, rawVal] of Object.entries(incomingFields)) {
        const currNorm = normalizePersonaValue(field, existing[field]);
        const nextNorm = normalizePersonaValue(field, rawVal);
        if (currNorm !== nextNorm) {
            changed[field] = nextNorm;
        }
    }

    let photoResult = { changed: false, filename: null, photo: await resolveCurrentPhotoUrl(supabase, existing) };
    if (categoryKey === null || categoryKey === 'profile_picture') {
        photoResult = await savePhotoIfChanged(supabase, photoFile, existing);
        if (photoResult.filename !== null) {
            const currPhoto = normalizePersonaValue('profile_picture', existing.profile_picture);
            const nextPhoto = normalizePersonaValue('profile_picture', photoResult.filename);
            if (currPhoto !== nextPhoto) {
                changed.profile_picture = nextPhoto;
            }
        }
    }

    const changedFields = Object.keys(changed);
    let updatedProfile = existing;
    if (changedFields.length > 0) {
        const { data: updated, error: updErr } = await supabase
            .from('persona')
            .update(changed)
            .eq('id', existing.id)
            .select()
            .single();
        if (updErr) throw new HttpError(500, updErr.message);
        updatedProfile = updated;
    }

    if (photoResult.changed && !changedFields.includes('profile_picture')) {
        changedFields.push('profile_picture');
    }

    const anythingChanged = changedFields.length > 0 || photoResult.changed;
    const label = categoryKey ? categoryKey.replace(/_/g, ' ') : 'Profile';
    const message = anythingChanged
        ? `${label.charAt(0).toUpperCase() + label.slice(1)} updated.`
        : 'No changes detected.';

    return jsonResponse('success', {
        message,
        changed: anythingChanged,
        changed_fields: changedFields,
        photo_changed: photoResult.changed,
        category: categoryKey,
        profile: normalizePersonaRow(updatedProfile),
        photo: photoResult.photo
    });
}

export function createPortfolioHandler(supabaseFactory) {
    return async function handle(request) {
        if (request.method === 'OPTIONS') {
            return new Response(null, { status: 204, headers: CORS_HEADERS });
        }

        try {
            const supabase = supabaseFactory();
            const { method, query, body, photoFile } = await parseRequest(request);

            if (method === 'GET') {
                const id = query.id && query.id !== '' ? query.id : null;
                const categoryParam = query.category && query.category !== '' ? query.category : null;

                if (categoryParam !== null) {
                    const categoryKey = resolveCategory(categoryParam);
                    if (!categoryKey) throw new HttpError(422, 'Unknown category.');

                    if (TABLE_CATEGORIES[categoryKey]) {
                        const itemId = resolveItemId(categoryKey, query, {});
                        const items = await fetchTableItems(supabase, categoryKey);
                        if (itemId !== null) {
                            const pk = TABLE_CATEGORIES[categoryKey].pk;
                            const item = items.find((r) => String(r[pk]) === String(itemId));
                            if (!item) throw new HttpError(404, 'Item not found.');
                            return jsonResponse('success', { category: categoryKey, item, items });
                        }
                        return jsonResponse('success', { category: categoryKey, items });
                    }

                    const personaQuery = id !== null
                        ? supabase.from('persona').select('*').eq('id', id).maybeSingle()
                        : supabase.from('persona').select('*').order('id', { ascending: true }).limit(1).maybeSingle();
                    const { data: profile, error } = await personaQuery;
                    if (error) throw new HttpError(500, error.message);
                    if (id !== null && !profile) throw new HttpError(404, 'Profile not found.');

                    const normalized = normalizePersonaRow(profile);
                    const data = {};
                    for (const f of PERSONA_CATEGORIES[categoryKey]) {
                        data[f] = normalized ? normalized[f] : '';
                    }
                    return jsonResponse('success', {
                        category: categoryKey,
                        data,
                        profile: normalized,
                        photo: await resolveCurrentPhotoUrl(supabase, normalized)
                    });
                }

                const { data: rawProfiles, error: profErr } = id !== null
                    ? await supabase.from('persona').select('*').eq('id', id)
                    : await supabase.from('persona').select('*').order('id', { ascending: true });
                if (profErr) throw new HttpError(500, profErr.message);

                const profiles = (rawProfiles || []).map(normalizePersonaRow);
                if (id !== null && profiles.length === 0) {
                    throw new HttpError(404, 'Profile not found.');
                }

                const categoryEntries = await Promise.all(
                    Object.keys(TABLE_CATEGORIES).map(async (key) => [key, await fetchTableItems(supabase, key)])
                );
                const categoriesPayload = Object.fromEntries(categoryEntries);

                return jsonResponse('success', {
                    profiles,
                    photo: await resolveCurrentPhotoUrl(supabase, profiles[0] || null),
                    ...categoriesPayload
                });
            }

            if (['POST', 'PUT', 'PATCH', 'DELETE'].includes(method)) {
                await authorizeWrite(request, supabase);

                const categoryParam = query.category ?? body.category ?? null;
                let categoryKey = null;
                let allowedFields = null;

                if (categoryParam !== null && categoryParam !== '') {
                    categoryKey = resolveCategory(categoryParam);
                    if (!categoryKey) throw new HttpError(422, 'Unknown category.');
                    if (TABLE_CATEGORIES[categoryKey]) {
                        return await handleTableCategory(supabase, method, categoryKey, query, body);
                    }
                    allowedFields = PERSONA_CATEGORIES[categoryKey];
                }

                if (method === 'DELETE') {
                    const id = query.id ?? body.id ?? null;
                    if (id === null || id === '') throw new HttpError(422, 'A profile ID is required.');
                    const { data: existing, error: findErr } = await supabase
                        .from('persona')
                        .select('id')
                        .eq('id', id)
                        .maybeSingle();
                    if (findErr) throw new HttpError(500, findErr.message);
                    if (!existing) throw new HttpError(404, 'Profile not found.');

                    const { error: delErr } = await supabase.from('persona').delete().eq('id', id);
                    if (delErr) throw new HttpError(500, delErr.message);
                    return jsonResponse('success', { message: 'Profile deleted.', changed: true });
                }

                const id = query.id ?? body.id ?? null;
                const targetId = id !== null && id !== '' ? id : null;
                const incomingFields = extractPersonaInput(body, allowedFields);

                if (targetId !== null) {
                    const { data: existing, error: findErr } = await supabase
                        .from('persona')
                        .select('*')
                        .eq('id', targetId)
                        .maybeSingle();
                    if (findErr) throw new HttpError(500, findErr.message);
                    if (!existing) throw new HttpError(404, 'Profile not found.');
                    return await handlePersonaUpdate(supabase, existing, incomingFields, categoryKey, photoFile);
                }

                const { data: primary, error: primErr } = await supabase
                    .from('persona')
                    .select('*')
                    .order('id', { ascending: true })
                    .limit(1)
                    .maybeSingle();
                if (primErr) throw new HttpError(500, primErr.message);

                const isPartialOrCategoryUpdate = method === 'PUT' || method === 'PATCH' || categoryKey !== null
                    || (photoFile && !incomingFields.first_name && !incomingFields.last_name)
                    || (primary && !incomingFields.first_name && !incomingFields.last_name);

                if (isPartialOrCategoryUpdate) {
                    if (primary) {
                        return await handlePersonaUpdate(supabase, primary, incomingFields, categoryKey, photoFile);
                    }

                    if (categoryKey === 'profile_picture' || (photoFile && Object.keys(incomingFields).length === 0)) {
                        const photoResult = await savePhotoIfChanged(supabase, photoFile, null);
                        return jsonResponse('success', {
                            message: photoResult.changed ? 'Profile photo updated.' : 'No changes detected.',
                            changed: photoResult.changed,
                            changed_fields: photoResult.changed ? ['profile_picture'] : [],
                            photo_changed: photoResult.changed,
                            category: 'profile_picture',
                            profile: null,
                            photo: photoResult.photo
                        });
                    }

                    if (categoryKey === null && method !== 'PATCH') {
                        throw new HttpError(422, 'A profile ID is required.');
                    }
                } else if (!incomingFields.first_name || !incomingFields.last_name) {
                    throw new HttpError(422, 'First name and last name are required.');
                }

                const rowToInsert = {};
                for (const field of PERSONA_FIELDS) {
                    if (field === 'profile_picture') continue;
                    if (Object.hasOwn(incomingFields, field)) {
                        rowToInsert[field] = normalizePersonaValue(field, incomingFields[field]);
                    } else if (field === 'sex') {
                        rowToInsert[field] = 'Female';
                    } else if (field === 'year' || field === 'zip_code') {
                        rowToInsert[field] = 0;
                    } else {
                        rowToInsert[field] = '';
                    }
                }

                const photoResult = (!categoryKey || categoryKey === 'profile_picture')
                    ? await savePhotoIfChanged(supabase, photoFile, null)
                    : { changed: false, filename: null, photo: await resolveCurrentPhotoUrl(supabase, null) };
                if (photoResult.filename) {
                    rowToInsert.profile_picture = photoResult.filename;
                }

                const { data: created, error: insErr } = await supabase
                    .from('persona')
                    .insert(rowToInsert)
                    .select()
                    .single();
                if (insErr) throw new HttpError(500, insErr.message);

                return jsonResponse('success', {
                    message: categoryKey ? `${categoryKey.replace(/_/g, ' ')} saved.` : 'Profile created.',
                    changed: true,
                    changed_fields: Object.keys(rowToInsert),
                    photo_changed: photoResult.changed,
                    category: categoryKey,
                    profile: normalizePersonaRow(created),
                    photo: photoResult.photo
                }, 201);
            }

            throw new HttpError(405, 'Unsupported request method.');
        } catch (err) {
            if (err instanceof HttpError) {
                return jsonResponse('error', { message: err.message }, err.statusCode);
            }
            console.error('Portfolio API error:', err);
            return jsonResponse('error', { message: 'Database request failed.', error: err?.message || 'Unknown error' }, 500);
        }
    };
}

function defaultSupabaseFactory() {
    const url = process.env.SUPABASE_URL;
    const key = process.env.SUPABASE_SERVICE_ROLE_KEY;
    if (!url || !key) {
        throw new HttpError(500, 'Supabase environment variables (SUPABASE_URL, SUPABASE_SERVICE_ROLE_KEY) are not configured.');
    }
    return createClient(url, key, { auth: { persistSession: false } });
}

const handler = createPortfolioHandler(defaultSupabaseFactory);

export const GET = handler;
export const POST = handler;
export const PUT = handler;
export const PATCH = handler;
export const DELETE = handler;
export const OPTIONS = handler;
