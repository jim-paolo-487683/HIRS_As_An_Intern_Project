import { defineStore } from "pinia";
import type { PermissionType } from "./roles-features-permissions-template";
import type { User } from "@/types";

export const useRolePermissionFeatureViewer = defineStore(
  "rolePermissionFeatureViewer",
  {
    state: () => ({
      user: null as User | null,
    }),

    actions: {
      setUser(user: User) {
        this.user = user;
      },

      permissionWrapper(featureTag: string, permission: string): boolean {
        if (!this.user) return false;

        const features = this.user.user_features || [];
        const feature = features.find((f) => f.tag === featureTag);
        if (!feature) return false;

        return (feature.permissions || []).includes(permission);
      },

      viewWrapper(
        allowedRoles: string[] = [],
        allowedFeatures: string[] = [],
        allowedPermissions: readonly string[] | PermissionType[] = [],
        userContext: User | null = null
      ): boolean {
        const user = userContext || this.user;
        if (!user) return false;

        const features = user.user_features || [];
        const roles = user.roles || [];

        // If no restrictions passed → allow
        if (
          allowedRoles.length === 0 &&
          allowedFeatures.length === 0
        ) {
          return true;
        }

        // Role check
        if (allowedRoles.length > 0) {
          const hasRole = roles.some((role) => allowedRoles.includes(role.name));
          if (!hasRole) return false;
        }

        // Feature + Permission check
        if (allowedFeatures.length > 0) {
          const matchingFeatures = features.filter((feature) =>
            allowedFeatures.includes(feature.tag)
          );

          if (matchingFeatures.length === 0) return false;

          if (allowedPermissions.length > 0) {
            const hasPermission = matchingFeatures.some((f) =>
              (f.permissions || []).some((p) =>
                (allowedPermissions as readonly string[]).includes(p)
              )
            );
            if (!hasPermission) return false;
          }
        }

        return true;
      },
    },
  }
);
