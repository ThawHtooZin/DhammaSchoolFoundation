<?php

return [
    'unavailable' => 'Donation transfers are temporarily unavailable. Please try again later.',
    'idempotency_conflict' => 'This submission key was already used for different donation details.',
    'submitted' => 'Your donation request was submitted and is awaiting payment verification.',
    'already_reviewed' => 'This donation has already been reviewed.',
    'approved' => 'Donation approved. The donor will receive a certificate by email.',
    'rejected' => 'Donation rejected. The donor has been notified.',
    'fields' => ['donor_name' => 'donor name', 'email' => 'email address', 'phone' => 'phone number', 'amount' => 'donation amount', 'payment_method_id' => 'payment method', 'message' => 'message', 'payment_slip' => 'payment slip', 'language' => 'language', 'idempotency_key' => 'submission key'],
    'validation' => [
        'required' => 'The :attribute field is required.', 'string' => 'The :attribute must be text.', 'email' => 'Enter a valid :attribute.',
        'integer' => 'The :attribute must be a whole number.', 'min' => 'The :attribute must be at least :min.', 'max' => 'The :attribute may not be greater than :max.',
        'image' => 'Upload a valid image for :attribute.', 'mimes' => 'The :attribute must be a JPG or PNG image.', 'extensions' => 'The :attribute must use JPG or PNG format.',
        'uuid' => 'The :attribute is invalid. Please try again.', 'in' => 'The selected :attribute is not supported.', 'exists' => 'Choose an available :attribute.',
    ],
    'mail' => [
        'pending_subject' => 'Your donation is being reviewed', 'approved_subject' => 'Your donation has been approved', 'rejected_subject' => 'An update on your donation',
        'greeting_approved' => 'Thank you, :name!', 'greeting_rejected' => 'Hello :name,',
        'pending_body' => 'We received your donation and payment slip. Your payment is awaiting verification.',
        'approved_body' => 'Your donation has been verified and approved. Your donation certificate is ready.',
        'rejected_body' => 'We could not verify your donation. Please review the reason below.', 'reason' => 'Reason: :reason',
        'certificate_action' => 'View donation certificate', 'thanks' => 'Thank you for supporting Dhamma education.',
    ],
];
