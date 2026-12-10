export function enquiryDraftUrl(recipient, subject, lines) {
    const body = encodeURIComponent(['Hello Algoritha,', '', ...lines].join('\r\n'));
    return 'mailto:' + recipient + '?subject=' + encodeURIComponent(subject) + '&body=' + body;
}
