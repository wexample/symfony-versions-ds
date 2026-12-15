<script>
import ButtonMenu from '@wexample/symfony-design-system/components/button-menu/button-menu.vue';
import Marker from '@wexample/symfony-design-system/components/marker/marker.vue';
import AgentNavigation from '@wexample/symfony-loader/js/Class/AgentNavigation';
import { agentNamed } from '@wexample/symfony-design-system/js/Helper/AgentNamedHelper';

// The versions of a record — a scenario, a pipeline, a strategy —, in a
// bar: the one opened is its value, the others to go to (`options`, each the
// address of its page and its number); in its frame, the menu of what is
// done to it (`items`): publish a draft, make the next one, put it away…
// Its state — draft, published, put away — before it (`state`). Another
// picked, its page opened. To an agent (`version-field.ai.yml`), the
// versions by their numbers, the one opened and its state; another gone to
// as picked here. What is done to it is its menu's (button-menu), read on
// its own. Its props, `version_field()` builds them (VersionExtension).
export default {
  template: '#vue-template-wexample-symfony-versions-ds-bundle-components-version-field-version-field',

  components: {
    ButtonMenu,
    DsMarker: Marker
  },

  props: {
    // `{ label, value, options: [{ value, label }], actionsLabel, items, state: { tone, label, glyph } }`.
    version: {
      type: Object,
      required: true
    }
  },

  methods: {
    getAgentLabel() {
      return this.version.label || undefined;
    },

    getAgentState() {
      const current = (this.version.options ?? []).find((option) => option.value === this.version.value);

      return { version: current?.label ?? null, ...(this.version.state?.label ? { state: this.version.state.label } : {}) };
    },

    getAgentActions() {
      return {
        versions: () => ({
          versions: (this.version.options ?? []).map((option) => ({ version: option.label, ...(option.value === this.version.value ? { current: true } : {}) }))
        }),
        go: ({ version }) => {
          const option = agentNamed(this.version.options ?? [], version, 'version', (candidate) => candidate.label);

          return new AgentNavigation(option.value, { opened: option.label });
        }
      };
    },

    onChange(event) {
      if (event.target.value && event.target.value !== this.version.value) {
        window.location.href = event.target.value;
      }
    }
  }
};
</script>
