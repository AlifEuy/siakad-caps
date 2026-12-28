export function createSchoolClockFormatter(timeZone = 'Asia/Jakarta') {
    // Build these once; a tick only formats the current instant and updates text.
    let clock;
    try { clock = new Intl.DateTimeFormat('en-GB', { timeZone, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' }); }
    catch { timeZone = 'Asia/Jakarta'; clock = new Intl.DateTimeFormat('en-GB', { timeZone, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' }); }
    const date = new Intl.DateTimeFormat('id-ID', { timeZone, weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' });
    const shortDate = new Intl.DateTimeFormat('id-ID', { timeZone, day: 'numeric', month: 'short', year: 'numeric' });
    const zone = { 'Asia/Jakarta': 'WIB', 'Asia/Pontianak': 'WIB', 'Asia/Makassar': 'WITA', 'Asia/Jayapura': 'WIT' }[timeZone];
    const zoneFormatter = new Intl.DateTimeFormat('en-GB', { timeZone, timeZoneName: 'short' });
    return instant => ({
        time: clock.format(instant), date: date.format(instant), shortDate: shortDate.format(instant),
        zone: zone || zoneFormatter.formatToParts(instant).find(part => part.type === 'timeZoneName')?.value || timeZone,
        iso: instant.toISOString(),
    });
}

export function startSchoolClock() {
    const element = document.querySelector('[data-ui-clock]');
    if (!element) return;
    const format = createSchoolClockFormatter(element.dataset.timeZone);
    const fields = Object.fromEntries(['time', 'date', 'date-short', 'zone'].map(name => [name, element.querySelector(`[data-ui-clock-${name}]`)]));
    let timer;
    const stop = () => { clearTimeout(timer); timer = null; };
    const tick = () => {
        stop();
        if (document.hidden) return;
        const value = format(new Date());
        for (const [name, text] of Object.entries({ time: value.time, date: value.date, 'date-short': value.shortDate, zone: value.zone })) {
            if (fields[name] && fields[name].textContent !== text) fields[name].textContent = text;
        }
        element.dateTime = value.iso;
        element.setAttribute('aria-label', `Waktu sekolah, ${value.date}, ${value.time} ${value.zone}`);
        timer = setTimeout(tick, 1020 - Date.now() % 1000);
    };
    // Deliberately no aria-live: seconds should never interrupt a screen reader.
    document.addEventListener('visibilitychange', tick);
    window.addEventListener('pagehide', stop);
    window.addEventListener('pageshow', tick);
    tick();
}
