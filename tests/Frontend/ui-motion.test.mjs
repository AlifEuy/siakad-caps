import test from 'node:test';
import assert from 'node:assert/strict';
import { rollingDigitPositions, layoutDeltas, canRestoreRemoval } from '../../resources/js/ui-motion.js';

test('rolling numbers preserve the actual digits, including zero', () => {
    for (const value of ['0', '32', '105', '9001']) {
        assert.equal(rollingDigitPositions(value).map(position => position % 10).join(''), value);
    }
});

test('dates, descriptive statuses and decimal values remain ordinary text', () => {
    for (const value of ['2026/2027', 'Kelas 4A', 'Sudah diisi', '72.5', '', '-4']) {
        assert.equal(rollingDigitPositions(value), null);
    }
});

test('layout animation moves surviving items from their previous positions', () => {
    const before = [{ key: 'a', x: 12, y: 100 }, { key: 'b', x: 12, y: 180 }, { key: 'c', x: 12, y: 260 }];
    const after = [{ key: 'b', x: 12, y: 100 }, { key: 'c', x: 12, y: 180 }, { key: 'new', x: 12, y: 260 }];
    assert.deepEqual(layoutDeltas(before, after), [{ key: 'b', x: 0, y: 80 }, { key: 'c', x: 0, y: 80 }]);
});

test('layout animation ignores stable items and insignificant rounding changes', () => {
    assert.deepEqual(layoutDeltas([{ key: 'a', x: 1, y: 100 }], [{ key: 'a', x: 1, y: 100.5 }]), []);
});

const snapshot = { version: 1, path: '/admin/siswa?status=aktif', time: 1000, deleted: '/admin/siswa/1', items: [{ key: '/admin/siswa/2', x: 12, y: 180 }] };

test('a successful removal can animate on the same filtered page', () => {
    assert.equal(canRestoreRemoval(snapshot, snapshot.path, ['/admin/siswa/2'], 2000), true);
});

test('a failed deletion never animates as if it succeeded', () => {
    assert.equal(canRestoreRemoval(snapshot, snapshot.path, ['/admin/siswa/1', '/admin/siswa/2'], 2000), false);
});

test('back navigation, expired state and different filters do not replay deletion', () => {
    assert.equal(canRestoreRemoval(snapshot, snapshot.path, [], 17000), false);
    assert.equal(canRestoreRemoval(snapshot, snapshot.path, [], 500), false);
    assert.equal(canRestoreRemoval(snapshot, '/admin/siswa?status=lulus', [], 2000), false);
});

test('malformed stored layout data safely skips animation', () => {
    for (const value of [null, {}, { ...snapshot, items: [null] }, { ...snapshot, items: [{ key: 'x', x: 'bad', y: 0 }] }]) {
        assert.equal(Boolean(canRestoreRemoval(value, snapshot.path, [], 2000)), false);
    }
});
