# SSL Forge

**Vendor:** CraniumIT  
**Category:** Browser-first SSL and PKI toolkit  
**Product page:** https://craniumit.com/ssl-forge.html  
**Pricing page:** None — use https://craniumit.com/contact.html  
**Live demo:** https://ssl-forge.198-251-72-41.nip.io/  

## Summary

Self-hosted, browser-first certificate workflows where sensitive key material stays in the browser. Built for enterprise certificate governance and air-gapped deployments. A public demo is available so teams can try CSR generation, certificate inspection, and the SSL checker before deploying on their own network.

## Features

- CSR and private-key generation in the browser (RSA and ECC), plus short-lived self-signed certificates for labs and staging  
- Certificate decode, side-by-side diff, and chain validation, including P7B upload  
- Format conversion between PEM, DER, PFX/P12, and P7B without uploading private keys  
- Graded SSL URL checker: TLS protocol matrix, chain and trust, HSTS, CAA, security headers, bulk scan, history, expiry reminders, and a monitor watchlist  
- OCSP and CRL revocation checks, plus Certificate Transparency lookups  
- Host-to-IP conversion, CIDR expansion, and DNS lookups that can jump into the SSL checker  
- Web-server install and renewal guides for IIS, Apache, Nginx, WebLogic, WebSphere, and Tomcat  
- ACME HTTP-01 and DNS-01 challenge helper  
- Self-hosted on PHP 8 with SQLite — air-gap ready, no cloud account  

## Who it is for

Security and PKI engineers, platform and DevOps teams, infrastructure administrators, and GRC or audit teams who create, verify, and monitor certificates without sending key material to a third party.

## Boundaries

SSL Forge is a toolkit, not a certificate authority. Server-side probes (SSL checks, DNS, OCSP/CRL, and Certificate Transparency lookups) need outbound network access from the host. A private key is only as safe as the workstation it is generated on.

## Licensing

Contact **info@craniumit.com** for commercial licensing, packaging, and deployment options. There is no public pricing page.
