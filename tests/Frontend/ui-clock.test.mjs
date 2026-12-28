import test from 'node:test';
import assert from 'node:assert/strict';
import { createSchoolClockFormatter } from '../../resources/js/ui-clock.js';

test('school clock uses the configured timezone through midnight and keeps a 24-hour clock', () => {
    const format = createSchoolClockFormatter('Asia/Jakarta');
    const before = format(new Date('2026-12-28T16:59:59Z'));
    const after = format(new Date('2026-12-28T17:00:00Z'));
    assert.equal(before.time, '23:59:59');
    assert.equal(after.time, '00:00:00');
    assert.match(before.date, /28 Des 2026/);
    assert.match(after.date, /29 Des 2026/);
    assert.equal(after.zone, 'WIB');
    assert.equal(after.iso, '2026-12-28T17:00:00.000Z');
});

test('school clock supports other school timezones and handles an invalid timezone', () => {
    const instant = new Date('2026-12-28T00:00:00Z');
    const central = createSchoolClockFormatter('Asia/Makassar')(instant);
    const eastern = createSchoolClockFormatter('Asia/Jayapura')(instant);
    assert.equal(central.time, '08:00:00');
    assert.equal(central.zone, 'WITA');
    assert.equal(eastern.time, '09:00:00');
    assert.equal(eastern.zone, 'WIT');
    assert.equal(createSchoolClockFormatter('invalid/zone')(instant).time, '07:00:00');
});
