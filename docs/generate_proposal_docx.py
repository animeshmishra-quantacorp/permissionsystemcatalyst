#!/usr/bin/env python3
"""Generate a client-facing Word proposal from the DSS incident assessment."""

from docx import Document
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_LINE_SPACING
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Inches, Pt, RGBColor
from pathlib import Path

NAVY = RGBColor(0x1B, 0x3A, 0x5F)
ACCENT = RGBColor(0xC4, 0x5C, 0x26)
DARK = RGBColor(0x22, 0x22, 0x22)
GRAY = RGBColor(0x55, 0x55, 0x55)
WHITE = RGBColor(0xFF, 0xFF, 0xFF)
ROW_ALT = "F4F7FA"
HEADER_BG = "1B3A5F"


def set_run_font(run, name="Calibri", size=11, bold=False, color=DARK, italic=False):
    run.font.name = name
    run._element.rPr.rFonts.set(qn("w:eastAsia"), name)
    run.font.size = Pt(size)
    run.bold = bold
    run.italic = italic
    run.font.color.rgb = color


def shade_cell(cell, hex_color):
    tc = cell._tc
    tcPr = tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:fill"), hex_color)
    shd.set(qn("w:val"), "clear")
    tcPr.append(shd)


def set_cell_border(cell):
    tc = cell._tc
    tcPr = tc.get_or_add_tcPr()
    tcBorders = OxmlElement("w:tcBorders")
    for edge in ("top", "left", "bottom", "right"):
        el = OxmlElement(f"w:{edge}")
        el.set(qn("w:val"), "single")
        el.set(qn("w:sz"), "4")
        el.set(qn("w:space"), "0")
        el.set(qn("w:color"), "B0B8C1")
        tcBorders.append(el)
    tcPr.append(tcBorders)


def cell_text(cell, text, *, bold=False, color=DARK, size=10, align="left"):
    cell.text = ""
    p = cell.paragraphs[0]
    if align == "center":
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(2)
    p.paragraph_format.space_after = Pt(2)
    run = p.add_run(text)
    set_run_font(run, size=size, bold=bold, color=color)
    set_cell_border(cell)


def add_table(doc, headers, rows):
    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = True
    for i, h in enumerate(headers):
        cell_text(table.rows[0].cells[i], h, bold=True, color=WHITE, size=10)
        shade_cell(table.rows[0].cells[i], HEADER_BG)
    for r_i, row in enumerate(rows):
        for c_i, val in enumerate(row):
            cell_text(table.rows[r_i + 1].cells[c_i], val, size=10)
            if r_i % 2 == 1:
                shade_cell(table.rows[r_i + 1].cells[c_i], ROW_ALT)
    doc.add_paragraph()
    return table


def heading(doc, text, level=1):
    p = doc.add_heading(text, level=level)
    for run in p.runs:
        run.font.color.rgb = NAVY
        run.font.name = "Calibri"


def body(doc, text, *, bold=False, italic=False):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(8)
    p.paragraph_format.line_spacing = 1.15
    run = p.add_run(text)
    set_run_font(run, bold=bold, italic=italic)
    return p


def bullet(doc, text, level=0):
    p = doc.add_paragraph(style="List Bullet")
    p.clear()
    p.paragraph_format.left_indent = Cm(1.25 + level * 0.5)
    run = p.add_run(text)
    set_run_font(run, size=11)
    return p


def make():
    doc = Document()
    section = doc.sections[0]
    section.top_margin = Cm(1.8)
    section.bottom_margin = Cm(1.8)
    section.left_margin = Cm(2.0)
    section.right_margin = Cm(2.0)

    header = section.header.paragraphs[0]
    header.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    r = header.add_run("DSS Application Server  ·  Confidential — Client Review")
    set_run_font(r, size=9, color=GRAY, italic=True)

    footer = section.footer.paragraphs[0]
    footer.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = footer.add_run(
        "Technical Assessment & Rectification Proposal  |  On-site 13 August 2026  |  Page "
    )
    set_run_font(r, size=8, color=GRAY)
    # page number field
    fld = OxmlElement("w:fldChar")
    fld.set(qn("w:fldCharType"), "begin")
    instr = OxmlElement("w:instrText")
    instr.set(qn("xml:space"), "preserve")
    instr.text = " PAGE "
    fld2 = OxmlElement("w:fldChar")
    fld2.set(qn("w:fldCharType"), "end")
    run = footer.add_run()
    run._r.append(fld)
    run._r.append(instr)
    run._r.append(fld2)
    set_run_font(run, size=8, color=GRAY)

    # Title block
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_after = Pt(4)
    run = p.add_run("TECHNICAL ASSESSMENT & RECTIFICATION PROPOSAL")
    set_run_font(run, size=20, bold=True, color=NAVY)

    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run("DSS PHP Web Application Server")
    set_run_font(run, size=14, color=ACCENT, bold=True)

    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run(
        "IP 203.193.191.37  ·  dss.dreamtechindia.co.in\n"
        "Remote assessment: 12–14 August 2026  ·  On-site inspection: 13 August 2026"
    )
    set_run_font(run, size=11, color=GRAY)

    add_table(
        doc,
        ["Document", "Detail"],
        [
            ["Document type", "Findings, work completed, and proposed rectification"],
            ["Classification", "For client review and approval"],
            ["On-site visit", "13 August 2026"],
            ["Status as of 14 August 2026", "Server not healthy on the network; local OS not reliably booting"],
        ],
    )

    heading(doc, "1. Executive summary")
    body(
        doc,
        "The DSS application server is not in a healthy operating state. Remote checks on "
        "12 August 2026 showed the machine still powered on and reachable on the network, "
        "but SSH, Webmin, and the website were already failing. An on-site visit on "
        "13 August 2026 confirmed the root issue is storage hardware / filesystem I/O failure, "
        "not a simple password, firewall, or Apache configuration error.",
    )
    body(
        doc,
        "The Linux XFS filesystem on logical volume dm-6 reported repeated disk I/O errors "
        "and then shut itself down. After a hard power cycle, the server did not boot the "
        "local operating system and fell through to network (PXE) boot. Until the disk/RAID "
        "subsystem is diagnosed and repaired or replaced, SSH, Apache, Webmin, and the PHP "
        "application cannot be restored reliably.",
    )
    body(
        doc,
        "This proposal records all work already performed, all findings, and the recommended "
        "next steps for client approval.",
        italic=True,
    )

    heading(doc, "2. Asset identification")
    add_table(
        doc,
        ["Item", "Detail"],
        [
            ["Public IP", "203.193.191.37"],
            ["Hostnames", "dss.dreamtechindia.co.in (online.jiada.co.in also resolves here)"],
            ["Intended remote access", "SSH port 22321; Webmin HTTPS port 10000"],
            ["Application", "PHP 5.x web application on Apache"],
            ["Database", "MariaDB 10.3.27 (banner observed while OS was partially up)"],
            ["Other services observed", "FTP, Apache HTTP/HTTPS"],
            ["Hardware (console / firmware)", "HP server; HP Ethernet 1Gb 2-port 330i; Dynamic Smart Array B140i"],
            ["Console", "Dell monitor attached on site"],
            ["Boot menu OS entries", "CentOS, CentOS 6, ubuntu"],
        ],
    )

    heading(doc, "3. Work completed so far")
    heading(doc, "3.1 Remote assessment — 12 August 2026", 2)
    body(
        doc,
        "The following was performed from the internet before on-site access was available:",
    )
    for t in [
        "DNS resolution and ICMP ping",
        "TCP checks on SSH (22 and 22321), HTTP/HTTPS (80/443), Webmin (10000), FTP (21), MariaDB (3306)",
        "Apache HTTP/HTTPS inspection (headers, body, virtual hosts, common application paths)",
        "TLS certificate inspection on port 443",
        "SSH handshake tests, including legacy algorithm attempts",
        "Webmin HTTPS/HTTP and multiple TLS protocol versions",
        "FTP and MariaDB login attempts using credentials supplied by the previous administrator (authentication only; no brute-force)",
        "Scan of alternate management ports and common PHP/admin URLs",
        "Related hostname checks (dss.dreamtechindia.co.in, online.jiada.co.in, jiada.co.in)",
    ]:
        bullet(doc, t)
    body(
        doc,
        "Outcome: The server was online. Apache answered. SSH never reached a password prompt. "
        "Webmin did not complete TLS. FTP and MariaDB answered at protocol level but did not "
        "accept the supplied accounts from the internet.",
        bold=True,
    )

    heading(doc, "3.2 On-site visit — 13 August 2026", 2)
    body(doc, "Physical inspection of the server room and console was carried out.")
    add_table(
        doc,
        ["Activity", "Result"],
        [
            ["Visual check of console", "Repeating XFS filesystem I/O errors on volume dm-6"],
            ["Second terminal (Ctrl+Alt+F2 / F3)", "Blank screen — login terminals would not start"],
            ["Hard power-off and restart", "Machine powered; did not boot Linux from local disk"],
            ["POST / boot sequence", "PXE boot over HP NIC (IPv4, then IPv6)"],
            [
                "F11 one-time boot menu",
                "Opened successfully; local OS entries present (CentOS, CentOS 6, ubuntu) plus NIC/PXE and B140i optical",
            ],
            ["Keyboard / F11", "Keypress registered (menu highlight); boot menu is usable"],
        ],
    )

    heading(doc, "3.3 Remote re-check — 13–14 August 2026 (after hard shutdown)", 2)
    add_table(
        doc,
        ["Check", "12 August (before visit)", "After hard shutdown / 14 August"],
        [
            ["Ping", "Replied", "No reply (100% packet loss)"],
            ["Apache", "HTTP 403 Forbidden", "No website (reset / timeout)"],
            ["SSH 22321 / 22", "Dropped before login", "Connection reset"],
            ["Webmin", "TLS timeout", "Connection reset"],
            ["FTP / MariaDB", "Real service banners", "No banners"],
        ],
    )
    body(
        doc,
        "Outcome as of 14 August 2026: The host is not running a healthy operating system on "
        "the network. This is consistent with PXE / failed local boot, not a working CentOS instance.",
        bold=True,
    )

    heading(doc, "4. Technical findings")
    heading(doc, "4.1 Storage / filesystem (root cause)", 2)
    body(doc, "Console messages included:")
    for t in [
        'XFS (dm-6): metadata I/O error in "xfs_buf_iodone_callback_error" at daddr 0x44e7c000 len 32 error 5',
        "XFS (dm-6): Log I/O Error Detected. Shutting down filesystem",
        "XFS (dm-6): Please umount the filesystem and rectify the problem(s)",
    ]:
        bullet(doc, t)
    body(doc, "Interpretation:")
    for t in [
        "dm-6 is an LVM / device-mapper volume (typical for CentOS on HP with B140i).",
        "Linux error 5 is EIO — the kernel could not complete a disk read/write.",
        "XFS then took the filesystem offline to avoid further corruption.",
        "This explains blank extra terminals, dead SSH, hung Webmin, and a website that could not serve the application.",
        "HP Dynamic Smart Array B140i is firmware/“fake” RAID. Disk, SATA cable, backplane, or B140i faults commonly present as I/O errors on LVM devices.",
    ]:
        bullet(doc, t)

    heading(doc, "4.2 Boot / firmware", 2)
    for t in [
        "After hard restart, firmware did not load the OS from local disk.",
        "Boot path was Embedded LOM 1 Port 1 — HP Ethernet 330i — PXE IPv4, then IPv6.",
        "One-time boot menu still lists CentOS, so firmware enumerates OS boot entries; this is not proof that the array is healthy.",
        "Booting NIC/PXE will not start DSS, Apache, or SSH.",
    ]:
        bullet(doc, t)

    heading(doc, "4.3 SSH (ports 22321 and 22)", 2)
    for t in [
        "TCP connection succeeded (ports were not closed by an upstream firewall).",
        "SSH never sent a normal banner; the session closed or reset during key exchange.",
        "Authentication was never reached. Retrying passwords could not repair this from the internet.",
        "Conclusion: SSH failure was a symptom of a dying or shut-down filesystem, not an incorrect password.",
    ]:
        bullet(doc, t)

    heading(doc, "4.4 Apache / website", 2)
    for t in [
        "While the OS was still answering (12 August), Apache identified itself as Apache.",
        "Every tested URL returned 403 Forbidden, including /, /index.php, /login.php, /admin/, and phpMyAdmin-style paths.",
        "The same 403 occurred for Host headers dss.dreamtechindia.co.in, online.jiada.co.in, and the raw IP.",
        "HTTPS certificate was self-signed, common name *.online.jiada.co.in, expired 29 July 2025.",
        "Conclusion: Apache was running but the site was not usable. After storage shutdown and reboot, Apache stopped answering entirely.",
    ]:
        bullet(doc, t)

    heading(doc, "4.5 Webmin (port 10000)", 2)
    for t in [
        "TCP port was open; SSL/TLS handshake timed out (and later reset).",
        "HTTP to port 10000 also timed out.",
        "Webmin could not be used as a recovery panel.",
    ]:
        bullet(doc, t)

    heading(doc, "4.6 FTP and MariaDB", 2)
    for t in [
        "FTP presented “220 FTP Server ready”; supplied accounts returned 530 Login incorrect from the internet.",
        "MariaDB 10.3.27 accepted TCP connections; supplied accounts returned Access denied from remote IPs (common if root is allowed only from localhost).",
        "These services do not replace SSH and could not be used from the internet to repair the operating system.",
    ]:
        bullet(doc, t)

    heading(doc, "4.7 Items ruled out as the primary cause", 2)
    add_table(
        doc,
        ["Hypothesis", "Why it is not the root cause"],
        [
            ["Wrong SSH password", "SSH died before authentication"],
            ["SSH port blocked by internet firewall", "Ports accepted TCP connections"],
            ["Apache process fully stopped (12 August)", "Apache did respond (403 Forbidden)"],
            ["Only need to restart Apache remotely", "No working remote admin path; disk already failing"],
            ["PXE as a recovery method", "Network boot does not load this DSS operating system"],
        ],
    )

    heading(doc, "5. Probable cause")
    body(doc, "Primary: failure in the storage path — one or more of the following:")
    for t in [
        "Failing HDD/SSD (bad sectors or timeouts) on the OS or data volume",
        "B140i logical drive degraded or failed",
        "Loose, oxidised, or damaged SATA/power cables or drive caddy",
        "Controller or backplane fault, dust, or thermal disconnect of a drive",
    ]:
        bullet(doc, t)
    body(
        doc,
        "Contributing / environmental factors to verify on site: dust, high room temperature, "
        "unstable power or UPS, and aged disks with no recent SMART/RAID review.",
    )
    body(
        doc,
        "Secondary items after hardware is stable: Apache 403, expired SSL certificate, "
        "SSH/Webmin service recovery, and PHP 5.x application availability.",
    )

    heading(doc, "6. Proposed scope of work")
    body(
        doc,
        "Work is grouped so the client can approve hardware recovery first. Software repair "
        "without healthy disks risks further data loss.",
        italic=True,
    )

    heading(doc, "Phase A — Hardware diagnostic and rectification (mandatory)", 2)
    for t in [
        "Server-room environment note: temperature, UPS, power, visible damage.",
        "Controlled shutdown if the machine is running; isolate power.",
        "Photographic record of interior: disks, LEDs, cables, B140i, PSU, dust.",
        "Physical cleaning with compressed air: fans, heatsinks, PSU intake, drive bays, motherboard. No liquid on boards.",
        "Reseat RAM, disk caddies, SATA and power connectors.",
        "HP firmware tools (F9 System Utilities / Intelligent Provisioning / Smart Storage): record RAID level and OK / Degraded / Failed status per disk.",
        "iLO (if enabled): health logs and remote console from the office LAN.",
        "Disk tests: SMART, HP Insight Diagnostics, memory test.",
        "Written hardware health report with pass/fail per component.",
    ]:
        bullet(doc, t)
    body(doc, "Possible outcomes of Phase A:")
    for t in [
        "Disk/RAID repairable → proceed to Phase B.",
        "Disk/array failed → replacement disk(s) and restore from backup (Phase C). Client approval required before procurement.",
    ]:
        bullet(doc, t)

    heading(doc, "Phase B — Operating system and service recovery (if disks are healthy)", 2)
    for t in [
        "Boot CentOS from local disk (not PXE).",
        "If XFS is still dirty: repair only while unmounted, after SMART is acceptable.",
        "Restore SSH (port 22321), Apache, Webmin, MariaDB, and FTP as applicable.",
        "Confirm DSS virtual host and file permissions; clear the 403 Forbidden condition.",
        "Address SSL (expired / wrong hostname) with a new certificate for dss.dreamtechindia.co.in and related names if required.",
        "External verification: ping, HTTPS, SSH, Webmin.",
    ]:
        bullet(doc, t)

    heading(doc, "Phase C — If the array or disk is dead", 2)
    for t in [
        "Identify failed member(s); quote replacement HDD/SSD compatible with B140i.",
        "Rebuild or replace the logical drive in line with HP practice.",
        "Restore DSS application, database, and configuration from backup.",
        "If no valid backup exists, attempt best-effort data recovery from the failed volume (no guarantee of full recovery).",
        "Optional: recommend moving the OS off B140i fake RAID onto a more reliable disk layout.",
    ]:
        bullet(doc, t)

    heading(doc, "Phase D — Stabilisation (recommended)", 2)
    for t in [
        "RAID/SMART monitoring and disk-failure alerts.",
        "Documented backup job (application + MariaDB) with a restore test.",
        "SSH key-based admin access; disable unused network boot (PXE) in boot order.",
        "PHP 5.x is end-of-life — application upgrade is a separate proposal unless requested as part of this engagement.",
    ]:
        bullet(doc, t)

    heading(doc, "7. Deliverables")
    for t in [
        "This assessment (work done and findings).",
        "After Phase A: hardware diagnostic sheet (RAID, SMART, photographs, pass/fail).",
        "After Phase B/C: services restored, or a clear statement of what cannot be restored without new disks or backup.",
        "Brief handover: boot order, SSH port, Webmin, and backup status.",
    ]:
        bullet(doc, t)

    heading(doc, "8. Client responsibilities")
    for t in [
        "Approval to open the chassis and run disk/RAID diagnostics.",
        "Approval to replace disk(s) if tests fail (hardware cost extra unless covered under AMC).",
        "Latest backup location and restore credentials, if restore is required.",
        "On-site access, power, and a wired USB keyboard connected to the server USB ports.",
        "Confirmation of an authorised downtime window.",
    ]:
        bullet(doc, t)

    heading(doc, "9. Exclusions and risks")
    for t in [
        "No guarantee of full data recovery if the disk has already failed and backups are missing or stale.",
        "Repeated hard reboots on a failing XFS volume can worsen corruption and are not recommended.",
        "PHP 5.x / CentOS-era stack is obsolete; security hardening beyond emergency restore is a separate proposal.",
        "Credentials supplied for remote login did not provide a working internet login; they must be rotated after recovery.",
        "Network PXE boot is not a substitute for local OS repair.",
    ]:
        bullet(doc, t)

    heading(doc, "10. Commercial note")
    body(
        doc,
        "Professional fees, spare disks, RAID/controller parts, and SSL certificates are to be "
        "quoted on approval of this proposal. Hardware parts are typically charged at actuals. "
        "Phase A can be executed first; Phases B–D depend on diagnostic results.",
    )

    heading(doc, "11. Requested decision")
    body(doc, "The client is requested to approve:")
    for t in [
        "Phase A — full hardware diagnostic, internal cleaning, cable/drive reseat, RAID/SMART tests.",
        "Contingent Phase B or C — OS/service recovery or disk replacement and restore, based on Phase A.",
        "Phase D (optional) — backup, monitoring, and boot-order hardening so this outage is less likely to recur.",
    ]:
        bullet(doc, t)
    body(
        doc,
        "Until Phase A is completed, remote SSH/Apache recovery is not a viable fix.",
        bold=True,
    )

    heading(doc, "12. Summary for management")
    add_table(
        doc,
        ["Topic", "Status"],
        [
            ["DSS server on 12 August 2026", "Powered on; Apache 403; SSH/Webmin unusable"],
            ["On-site 13 August 2026", "XFS I/O failure on dm-6; filesystem shutdown"],
            ["After restart", "PXE boot; local CentOS still listed in F11 menu"],
            ["As of 14 August 2026", "Not healthy on the network (no ping / no web / no SSH)"],
            ["Root cause class", "Hardware / storage, not application password"],
            ["Next action", "Approve hardware diagnostic, cleaning, and RAID/disk tests"],
        ],
    )

    p = doc.add_paragraph()
    run = p.add_run(
        "Prepared following remote diagnostics (12–14 August 2026) and on-site inspection "
        "(13 August 2026). System passwords are intentionally omitted from this document."
    )
    set_run_font(run, size=10, italic=True, color=GRAY)

    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(18)
    run = p.add_run("Client acknowledgement")
    set_run_font(run, size=12, bold=True, color=NAVY)

    add_table(
        doc,
        ["", "Name / designation", "Signature", "Date"],
        [
            ["Prepared by", "", "", ""],
            ["Reviewed / approved by client", "", "", ""],
        ],
    )

    out = Path("/workspace/docs/DSS_Server_Rectification_Proposal.docx")
    doc.save(out)
    print(f"Wrote {out}")


if __name__ == "__main__":
    make()
