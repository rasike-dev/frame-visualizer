import { useState, type FormEvent } from 'react';

type Props = {
  ctaLabel: string;
  designReference?: string;
};

export function EnquiryPanel({ ctaLabel, designReference }: Props) {
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [message, setMessage] = useState('');
  const [submitted, setSubmitted] = useState(false);

  function onSubmit(event: FormEvent) {
    event.preventDefault();
    setSubmitted(true);
  }

  if (submitted) {
    return (
      <div className="pfv-enquiry-success" role="status">
        <p>
          <strong>Demo enquiry received.</strong> In production this would email Phoenix with your
          design details{designReference ? ` (ref ${designReference})` : ''}.
        </p>
        <button type="button" className="pfv-btn-secondary" onClick={() => setSubmitted(false)}>
          Send another demo enquiry
        </button>
      </div>
    );
  }

  return (
    <form className="pfv-enquiry" onSubmit={onSubmit}>
      <h3>Request a final quote</h3>
      <label className="pfv-field">
        <span>Name</span>
        <input value={name} onChange={(e) => setName(e.target.value)} required />
      </label>
      <label className="pfv-field">
        <span>Email</span>
        <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} required />
      </label>
      <label className="pfv-field">
        <span>Message (optional)</span>
        <textarea
          rows={3}
          value={message}
          onChange={(e) => setMessage(e.target.value)}
          placeholder="Any notes about glazing, delivery, or timing…"
        />
      </label>
      <button type="submit" className="pfv-cta pfv-cta-active">
        {ctaLabel}
      </button>
    </form>
  );
}
