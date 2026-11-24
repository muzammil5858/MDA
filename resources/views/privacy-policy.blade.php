<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MDA ESS App - System &amp; Privacy Policy</title>
    <style>
        :root {
            --navy: #11294a;
            --navy-2: #234e77;
            --text: #3a4458;
            --heading: #0f2646;
            --line: #e8ecf2;
            --bg: #f3f6fa;
            --accent: #f5c04f;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            background: linear-gradient(180deg, #f8f9fb, var(--bg));
            color: var(--text);
            line-height: 1.7;
            padding: 30px 16px;
        }
        .card {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(15, 38, 70, .10);
        }
        .header {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 36px 32px;
            color: #fff;
            background: linear-gradient(135deg, var(--navy), var(--navy-2));
        }
        .logo {
            flex: 0 0 56px;
            height: 56px;
            border-radius: 14px;
            background: linear-gradient(135deg, #f2b45a, var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            color: var(--navy);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
        }
        .header h1 { margin: 0; font-size: 26px; }
        .header p { margin: 4px 0 0; font-size: 15px; opacity: .9; }
        .content { padding: 28px 32px 8px; }
        .back { color: var(--navy-2); font-weight: 600; text-decoration: none; font-size: 15px; }
        h2 { color: var(--heading); font-size: 21px; margin: 26px 0 8px; }
        p { margin: 0 0 14px; font-size: 16px; }
        section { border-bottom: 1px solid var(--line); padding-bottom: 8px; }
        section:last-of-type { border-bottom: 0; }
        strong { color: #2b3447; }

        details {
            border: 1px solid var(--line);
            background: #f9fafc;
            border-radius: 12px;
            margin: 24px 0 18px;
        }
        summary {
            list-style: none;
            cursor: pointer;
            padding: 16px 22px;
            font-weight: 700;
            color: var(--heading);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        summary::-webkit-details-marker { display: none; }
        summary::after { content: "+"; font-size: 20px; color: var(--navy-2); }
        details[open] summary::after { content: "\00d7"; }
        .acc-body { padding: 6px 22px 12px; background: #fff; border-radius: 0 0 12px 12px; }
        ul { padding-left: 22px; margin: 0 0 14px; }
        li { margin-bottom: 8px; }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: #7a8394;
            background: #f9fafc;
            border-top: 1px solid var(--line);
        }
        @media (max-width: 600px) {
            .header { padding: 24px 20px; }
            .header h1 { font-size: 21px; }
            .content { padding: 22px 20px 8px; }
        }
    </style>
</head>
<body>
<div class="card">

    <div class="header">
        <div class="logo">MDA</div>
        <div>
            <h1>MDA App - System &amp; Privacy Policy</h1>
            <p>Mirpur Development Authority (MDA) ESS/HR-Property — Privacy, child protection protocols, &amp; secure data handling</p>
        </div>
    </div>

    <div class="content">
        <a class="back" href="{{ url('/') }}">&larr; Back to site</a>

        <section>
            <h2>Introduction</h2>
            <p>The <strong>MDA Employee Self Service (ESS) App &amp; MDA Property App</strong> are developed by the <strong>Mirpur Development Authority (MDA), Government of Azad Jammu &amp; Kashmir (AJ&amp;K)</strong> in collaboration with the <strong>Punjab Information Technology Board (PITB)</strong>. These mobile applications facilitate efficient human resource management, employee attendance tracking, leave approvals, profile verification, property management, and related administrative workflows for employees, property owners, and authorized MDA officials.</p>
            <p>The platform delivers secure, modern mobile capabilities including document scanning with built-in cropping, encrypted data transmission, and real-time tracking of service records, property records, and requests.</p>
        </section>

        <section>
            <h2>MDA HR / Employee Module</h2>
            <p>Designed for authorized MDA officials, HR management personnel, and registered employees, the application streamlines complete employee profile management, attendance, leave requests, and end-to-end human resource administration procedures.</p>
        </section>

        <section>
            <h2>MDA Property Module</h2>
            <p>Designed for registered property owners, applicants, authorized MDA officials, and estate management personnel, the application streamlines property management and related real estate workflows, including:</p>
            <ul>
                <li>Viewing property details, ownership, and allotment records linked to your CNIC.</li>
                <li>Submitting and tracking property transfer requests and applications.</li>
                <li>Viewing and managing property documents and attachments.</li>
                <li>Booking appointments and receiving status updates on requests.</li>
                <li>Responding to objections and notices related to your property file.</li>
            </ul>
            <p>Access to property records is restricted to verified and approved users, and each user can view only the records linked to their own credentials.</p>
        </section>

        <section>
            <h2>Commitment to Privacy and Safety</h2>
            <p>MDA is deeply committed to safeguarding employee and user privacy while maintaining a secure operational ecosystem. We collect strictly necessary information required for human resource and property services and enforce robust safeguards against unauthorized data access.</p>

            <details open>
                <summary>Child Protection, Safety &amp; CSAE Zero-Tolerance Policy</summary>
                <div class="acc-body">
                    <p>MDA enforces a strict <strong>zero-tolerance policy</strong> against Child Sexual Abuse and Exploitation (CSAE) and ensures that all digital platforms adhere to the highest standards of safety, ethical conduct, and data protection.</p>
                </div>
            </details>
        </section>

        <section>
            <h2>Information Collected</h2>
            <p>The application requests selective device permissions—including <strong>PHONE, CAMERA, SMS, CALENDAR, CONTACTS, LOCATION, INTERNET, SENSOR, STORAGE, and MICROPHONE</strong>—strictly as required to execute core functional utilities such as:</p>
            <ul>
                <li>Verifying employee attendance and geo-tagged duty locations.</li>
                <li>Capturing identity credentials and profile photographs.</li>
                <li>Scanning official HR, educational, and service documents.</li>
                <li>Dispatching real-time status updates and administrative notifications.</li>
            </ul>
        </section>

        <section>
            <h2>Information Use</h2>
            <p>Collected data is used strictly for processing employee requests (such as leaves, transfers, and NOCs), processing property requests and transfers, executing verified HR actions and payroll/service updates, and improving administrative and human resource service delivery across the official MDA ecosystem.</p>
        </section>

        <section>
            <h2>Data Security</h2>
            <p>We deploy modern administrative, technical, and physical security controls to protect sensitive personal, property, and employment records against unauthorized disclosure, alteration, loss, or misuse.</p>
        </section>

        <section>
            <h2>Contact Information</h2>
            <p>For inquiries, feedback, or compliance concerns regarding privacy controls or system operations, reach out to the <strong>Mirpur Development Authority (MDA), Government of AJ&amp;K</strong> through official government communication channels.</p>
        </section>
    </div>

    <div class="footer">Last updated: {{ now()->format('Y-m-d') }}</div>
</div>
</body>
</html>
