# Technical Assessment & Rectification Proposal

**Application / Host:** DSS Web Application  
**Server:** `203.193.191.37` · `dss.dreamtechindia.co.in`  
**On-site inspection:** 13 August 2026  
**Remote assessment:** 12–14 August 2026  
**Document type:** Findings, work completed, and proposed rectification  
**Classification:** For client review and approval

---

## 1. Executive summary

The DSS application server is **not in a healthy operating state**. Remote checks on 12 August 2026 showed the machine still powered on and reachable on the network, but **SSH, Webmin, and the website were already failing**. An on-site visit on **13 August 2026** confirmed the root issue is **storage hardware / filesystem I/O failure**, not a simple password, firewall, or Apache setting.

The Linux XFS filesystem on logical volume **`dm-6`** reported repeated **disk I/O errors** and then **shut itself down**. After a hard power cycle, the server **did not boot the local operating system** and fell through to **network (PXE) boot**. Until the disk/RAID subsystem is diagnosed and repaired (or replaced), **SSH, Apache, Webmin, and the PHP application cannot be restored reliably**.

This proposal records **all work already performed**, **all findings**, and the **recommended next steps** for client approval.

---

## 2. Asset identification

| Item | Detail |
|------|--------|
| Public IP | 203.193.191.37 |
| Hostnames | `dss.dreamtechindia.co.in` (also `online.jiada.co.in` resolves to the same IP) |
| Intended access | SSH port **22321**; Webmin ports **10000** (HTTPS) |
| Application | PHP 5.x web application on Apache |
| Database | MariaDB **10.3.27** (service banner observed while the OS was still partially up) |
| Other services observed | FTP (vs-style UNIX FTP), Apache HTTP/HTTPS |
| Hardware (from console / firmware) | **HP** tower/server; **HP Ethernet 1Gb 2-port 330i**; **Dynamic Smart Array B140i** |
| Console | Dell monitor attached on site |
| Boot menu OS entries | **CentOS**, CentOS 6, ubuntu |

---

## 3. Work completed so far

### 3.1 Remote assessment — 12 August 2026

The following was performed from the internet **before** on-site access:

- DNS resolution and ICMP ping
- TCP connectivity on SSH (22 and 22321), HTTP/HTTPS (80/443), Webmin (10000), FTP (21), MariaDB (3306)
- Apache HTTP/HTTPS response inspection (headers, body, virtual hosts, common application paths)
- TLS certificate inspection on port 443
- SSH handshake tests (including legacy algorithm attempts)
- Webmin HTTPS/HTTP and multiple TLS versions
- FTP and MariaDB login attempts using credentials supplied by the previous server administrator (authentication only; no brute force)
- Scan of alternate management ports and common PHP/admin URLs
- Related hostname checks (`dss.dreamtechindia.co.in`, `online.jiada.co.in`, `jiada.co.in`)

**Outcome:** The server was **online**. Apache answered. SSH never reached a password prompt. Webmin did not complete TLS. FTP and MariaDB answered at protocol level but **did not accept** the supplied accounts from the internet.

### 3.2 On-site visit — 13 August 2026

Physical inspection of the server room and console was carried out.

| Activity | Result |
|----------|--------|
| Visual check of console | Repeating **XFS filesystem I/O errors** on volume `dm-6` |
| Switch to second terminal (Ctrl+Alt+F2 / F3) | **Blank screen** — login terminals would not start |
| Hard power-off and restart | Machine powered; **did not boot Linux from disk** |
| POST / boot sequence | **PXE boot** over HP NIC (IPv4, then IPv6) |
| F11 one-time boot menu | Opened successfully; local OS entries present (**CentOS**, CentOS 6, ubuntu) plus NIC/PXE and B140i optical |
| Keyboard / F11 | Keypress **registered** (menu highlight); boot menu is usable |

### 3.3 Remote re-check — 13–14 August 2026 (after hard shutdown)

| Check | 12 Aug (before visit) | After hard shutdown / 14 Aug |
|--------|------------------------|------------------------------|
| Ping | Replied | **No reply (100% loss)** |
| Apache | HTTP **403 Forbidden** | **No website** (reset / timeout) |
| SSH 22321 / 22 | Dropped before login | **Connection reset** |
| Webmin | TLS timeout | **Connection reset** |
| FTP / MariaDB | Real service banners | **No banners** |

**Outcome as of 14 August 2026:** The host is **not running a healthy operating system** on the network. This matches PXE / failed local boot, not a working CentOS instance.

---

## 4. Technical findings (complete)

### 4.1 Storage / filesystem (root cause)

Console messages included:

- `XFS (dm-6): metadata I/O error in "xfs_buf_iodone_callback_error" at daddr 0x44e7c000 len 32 error 5`
- `XFS (dm-6): Log I/O Error Detected. Shutting down filesystem`
- `XFS (dm-6): Please umount the filesystem and rectify the problem(s)`

**Interpretation:**

- `dm-6` is an **LVM / device-mapper** volume (typical for CentOS on HP with B140i).
- Linux **error 5** is **EIO** — the kernel could not complete a disk read/write.
- XFS then **took the filesystem offline** to avoid further corruption.
- This explains blank extra terminals, dead SSH, hung Webmin, and a website that could not serve the application.

**HP Dynamic Smart Array B140i** is firmware/“fake” RAID. Failures of disk, SATA cable, backplane, or the B140i controller commonly present exactly as I/O errors on LVM devices.

### 4.2 Boot / firmware

- After hard restart, firmware **did not load the OS from local disk**.
- Boot path was **Embedded LOM 1 Port 1 — HP Ethernet 330i — PXE IPv4, then IPv6**.
- One-time boot menu still **lists CentOS**, so firmware at least **enumerates** OS boot entries; it is **not** proof that the array is healthy.
- Booting **NIC/PXE** will **not** start DSS, Apache, or SSH.

### 4.3 SSH (ports 22321 and 22)

Observed while the OS was still partially up (12 Aug):

- TCP connection **succeeded** (ports were not closed by an upstream firewall).
- SSH **never sent a normal banner**; session closed or **reset during key exchange**.
- Authentication **was never reached**. Changing or retrying passwords could not repair this from the internet.

**Conclusion:** SSH failure was a **symptom** of a dying/shut-down filesystem (and/or host firewall after I/O failure), not an incorrect password.

### 4.4 Apache / website

While the OS was still answering (12 Aug):

- Apache identified itself as **Apache**.
- **Every** tested URL returned **403 Forbidden**, including `/`, `/index.php`, `/login.php`, `/admin/`, and phpMyAdmin-style paths.
- Same 403 for Host headers: `dss.dreamtechindia.co.in`, `online.jiada.co.in`, and the raw IP.
- HTTPS certificate: self-signed, CN **`*.online.jiada.co.in`**, **expired 29 July 2025**.

**Conclusion:** Apache was **running** but the site was **not usable**. After storage shutdown and reboot, Apache **stopped answering** entirely.

### 4.5 Webmin (port 10000)

- TCP port open; **SSL/TLS handshake timed out** (and later reset).
- HTTP to port 10000 also timed out.
- Webmin could **not** be used as a recovery panel.

### 4.6 FTP and MariaDB

- FTP: `220 FTP Server ready`, `SYST` = UNIX; supplied accounts returned **530 Login incorrect** from the internet.
- MariaDB 10.3.27 accepted TCP connections; supplied accounts returned **Access denied** from remote IPs (common if `root` is allowed only from localhost).
- These services **do not** replace SSH and **cannot** be used from our side to repair the OS.

### 4.7 What was ruled out as the primary cause

| Hypothesis | Why it is not the root cause |
|------------|------------------------------|
| Wrong SSH password | SSH died **before** authentication |
| SSH port blocked by internet firewall | Ports **accepted TCP** |
| Apache process fully stopped (12 Aug) | Apache **did** respond (403) |
| “Only need to restart Apache remotely” | No working remote admin path; disk already failing |
| PXE as a recovery method | Network boot **does not** load this DSS OS |

---

## 5. Probable cause

**Primary:** Failure in the **storage path** — one or more of:

1. Failing HDD/SSD (bad sectors / timeout) on the OS or data volume  
2. **B140i** logical drive degraded/failed  
3. Loose, oxidised, or damaged **SATA/power cables** or drive caddy  
4. Controller / backplane fault, dust, or thermal shutdown of a drive  

**Contributing / environmental (to be verified on site):** dust, high room temperature, unstable power or UPS, aged disks with no recent SMART/RAID review.

**Secondary (after hardware is stable):** Apache 403, expired SSL certificate, SSH/Webmin service recovery, PHP 5.x application availability.

---

## 6. Proposed work (for client approval)

Work is grouped so the client can approve **hardware recovery first**. Software repair without healthy disks risks **further data loss**.

### Phase A — Hardware diagnostic and rectification (mandatory)

1. **Server-room environment note:** temperature, UPS, power, visible damage.  
2. **Controlled shutdown** (if the machine is running). Isolate power.  
3. **Photographic record** of interior: disks, LEDs, cables, B140i, PSU, dust.  
4. **Physical cleaning:** compressed air on fans, heatsinks, PSU intake, drive bays, motherboard. No liquid on boards.  
5. **Reseat** RAM, disk caddies, SATA and power connectors.  
6. **HP firmware tools:** F9 System Utilities / Intelligent Provisioning / Smart Storage — record RAID level and **OK / Degraded / Failed** status per disk.  
7. **iLO** (if enabled): health logs and remote console from office LAN.  
8. **Disk tests:** SMART, HP Insight Diagnostics, memory test.  
9. Written **hardware health report** with pass/fail per component.

**Possible outcomes of Phase A**

- Disk/RAID **repairable** → proceed to Phase B.  
- Disk/array **failed** → **replacement disk(s)** and restore from backup (Phase C). Client approval required before procurement.

### Phase B — Operating system and service recovery (if disks are healthy)

1. Boot **CentOS** from local disk (not PXE).  
2. If XFS is still dirty: repair **only unmounted**, after SMART is acceptable (`xfs_repair` check, then repair if approved).  
3. Restore **SSH** (port 22321), **Apache**, **Webmin**, **MariaDB**, **FTP** as applicable.  
4. Confirm DSS vhost, file permissions, and clear the **403 Forbidden** condition.  
5. Address **SSL** (expired / wrong hostname) — new certificate for `dss.dreamtechindia.co.in` (and related names if required).  
6. External verification: ping, HTTPS, SSH, Webmin.

### Phase C — If the array or disk is dead

1. Identify failed member(s); quote **replacement HDD/SSD** compatible with B140i.  
2. Rebuild or replace logical drive per HP practice.  
3. **Restore DSS application, database, and configs from backup.**  
4. If **no valid backup** exists, attempt **best-effort data recovery** from the failed volume (no guarantee of 100% recovery).  
5. Optional: recommend moving OS from **B140i fake RAID** to a more reliable disk layout.

### Phase D — Stabilisation (recommended)

1. RAID/SMART monitoring and disk-failure alerts.  
2. Documented backup job (application + MariaDB) with a restore test.  
3. SSH key-based admin access; disable unused network boot (PXE) in boot order.  
4. PHP 5.x is **end-of-life** — separately propose application upgrade (not part of emergency restore unless requested).

---

## 7. Deliverables

- This assessment (work done + findings)  
- After Phase A: hardware diagnostic sheet (RAID, SMART, photos, pass/fail)  
- After Phase B/C: services restored **or** a clear statement of what cannot be restored without new disks/backup  
- Brief handover: boot order, SSH port, Webmin, and backup status  

---

## 8. Client responsibilities

- Approval to open the chassis and run disk/RAID diagnostics  
- Approval to replace disk(s) if tests fail (hardware cost extra unless under AMC)  
- Latest **backup** location and credentials, if restore is required  
- On-site access, power, and a wired USB keyboard on the **server USB ports**  
- Confirmation of authorised downtime window  

---

## 9. Exclusions and risks

- **No guarantee** of full data recovery if the disk has already failed and backups are missing or stale  
- Repeated **hard reboots** on a failing XFS volume can **worsen** corruption — not recommended  
- PHP 5.x / CentOS 6-era stack is obsolete; security hardening beyond emergency restore is a **separate** proposal  
- Credentials supplied for remote login **did not** provide a working internet login; they will need rotation after recovery  
- Network PXE boot is **not** a substitute for local OS repair  

---

## 10. Commercial note

Professional fees, spare disks, RAID/controller parts, and SSL certificates are **to be quoted on approval of this proposal**. Hardware parts are typically charged at actuals. Phase A can be executed first; Phases B–D depend on diagnostic results.

---

## 11. Requested decision

The client is requested to approve:

1. **Phase A** — full hardware diagnostic, internal cleaning, cable/drive reseat, RAID/SMART tests.  
2. **Contingent Phase B or C** — OS/service recovery **or** disk replacement and restore, based on Phase A.  
3. **Phase D** (optional) — backup, monitoring, and boot-order hardening so this outage is less likely to recur.

Until Phase A is completed, **remote SSH/Apache recovery is not a viable fix**.

---

## 12. Summary table for management

| Topic | Status |
|-------|--------|
| DSS server on 12 Aug 2026 | Powered on; Apache 403; SSH/Webmin unusable |
| On-site 13 Aug 2026 | XFS I/O failure on `dm-6`; filesystem shutdown |
| After restart | PXE boot; local CentOS still listed in F11 menu |
| As of 14 Aug 2026 | Not healthy on the network (no ping / no web / no SSH) |
| Root cause class | **Hardware / storage**, not application password |
| Next action | Approve hardware diagnostic + cleaning + RAID/disk tests |

---

*Prepared following remote diagnostics (12–14 August 2026) and on-site inspection (13 August 2026).*  
*No system passwords are included in this document.*
