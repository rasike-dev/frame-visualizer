import { PROFILE_OPTIONS, type FeatureProfile } from './featureProfiles';

type Props = {
  activeProfile: FeatureProfile;
  onChange: (profile: FeatureProfile) => void;
};

export function ProfileSwitcher({ activeProfile, onChange }: Props) {
  const active = PROFILE_OPTIONS.find((option) => option.id === activeProfile) ?? PROFILE_OPTIONS[1]!;

  return (
    <section className="pfv-demo-bar" aria-labelledby="pfv-demo-heading">
      <div className="pfv-demo-bar-head">
        <div>
          <p className="pfv-demo-kicker">Stakeholder option review</p>
          <h2 id="pfv-demo-heading">Compare the three packages</h2>
          <p className="pfv-demo-note">
            Switch between Essential, Enhanced, and Premium to see what each option includes in this
            demonstration. Production will ship one selected profile.
          </p>
        </div>
        <div className="pfv-profile-tabs" role="tablist" aria-label="Feature profile">
          {PROFILE_OPTIONS.map((option) => {
            const selected = option.id === activeProfile;
            return (
              <button
                key={option.id}
                type="button"
                role="tab"
                aria-selected={selected}
                className={`pfv-profile-tab${selected ? ' is-active' : ''}`}
                onClick={() => onChange(option.id)}
              >
                {option.label}
              </button>
            );
          })}
        </div>
      </div>
      <div className="pfv-profile-detail">
        <p className="pfv-profile-tagline">
          <strong>{active.label}</strong> — {active.tagline}
        </p>
        <ul className="pfv-profile-highlights">
          {active.highlights.map((item) => (
            <li key={item}>{item}</li>
          ))}
        </ul>
      </div>
    </section>
  );
}
